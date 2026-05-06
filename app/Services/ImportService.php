<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Customer;
use App\Models\FxRate;
use App\Models\SalesEntry;
use App\Models\SalesImport;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ImportService
{
    public function __construct(
        private SapImportParser $parser,
        private readonly PointsService $points,
    ) {}

    /**
     * Upload file, compute hash, check for duplicates, parse, store entries.
     * Returns SalesImport (status=uploaded or previewed).
     *
     * @throws \RuntimeException if FX rate missing
     */
    public function upload(UploadedFile $file, User $uploader): SalesImport
    {
        $hash = hash_file('sha256', $file->getPathname());

        // Store file
        $storedPath = $file->storeAs(
            'private/imports',
            $hash . '_' . $file->getClientOriginalName(),
            'local'
        );

        // Parse — fresh instance so readonly props can be set on every upload call
        $this->parser = app(SapImportParser::class);
        $this->parser->parse($file->getPathname());
        $period   = $this->parser->period;
        $currency = $this->parser->currency;
        $salesOrg = $this->parser->salesOrg;

        // Resolve FX rate
        $fxRate    = null;
        $rateToEur = '1.000000';

        if ($currency !== 'EUR') {
            $fxRate = FxRate::forPeriod($period, $currency);
            if (! $fxRate) {
                throw new \RuntimeException(
                    __('import.ecb_missing', ['date' => Carbon::parse($period . '-01')->translatedFormat('j. M Y')])
                );
            }
            $rateToEur = (string) $fxRate->rate_to_eur;
        }

        // Compute per-customer points
        $computed = $this->parser->computePoints($rateToEur);

        // Create import record
        $import = SalesImport::create([
            'filename'     => $file->getClientOriginalName(),
            'file_hash'    => $hash,
            'period'       => $period,
            'sales_org'    => $salesOrg,
            'status'       => 'previewed',
            'row_count'    => count($this->parser->rows),
            'uploaded_by'  => $uploader->id,
        ]);

        // Persist entries
        $entries = [];
        foreach ($this->parser->rows as $row) {
            $sapId  = $row->sapId;
            $key    = $row->isStorno ? $sapId . '_storno' : $sapId;
            $calced = $computed[$key] ?? null;

            $entries[] = [
                'sales_import_id' => $import->id,
                'sap_id'          => $sapId,
                'company_name'    => $row->companyName,
                'sales_org'       => $row->salesOrg,
                'gross_amount'    => $row->grossAmount,
                'currency'        => $row->currency,
                'gross_eur'       => $calced ? $calced['gross_eur'] : null,
                'is_storno'       => $row->isStorno,
                'row_number'      => $row->rowNumber,
                'created_at'      => now(),
            ];
        }
        SalesEntry::insert($entries);

        $import->update(['customer_count' => count($computed)]);

        return $import;
    }

    /**
     * Commit a previewed import — create/update customers, credit/storno points.
     * Purely additive — never removes existing credits.
     */
    public function commit(SalesImport $import, User $committer): SalesImport
    {
        DB::transaction(function () use ($import, $committer) {
            $creditedAt  = Carbon::parse($import->period . '-01')->startOfMonth()->toDateTimeString();
            $totalPoints = 0;

            $entries = $import->entries()->get();

            // Group by sap_id to aggregate — fresh parser instance (readonly props can't be re-set on same object)
            $parser = app(SapImportParser::class);
            $parser->parse(
                Storage::disk('local')->path(
                    'private/imports/' . $import->file_hash . '_' . $import->filename
                )
            );
            $fxRate    = FxRate::forPeriod($import->period, $import->entries()->value('currency') ?? 'EUR');
            $rateToEur = $fxRate ? (string) $fxRate->rate_to_eur : '1.000000';
            $computed  = $parser->computePoints($rateToEur);

            foreach ($computed as $key => $data) {
                $isStorno = $data['is_storno'];
                $sapId    = $isStorno ? ($data['sap_id'] ?? str_replace('_storno', '', $key)) : $key;

                // Find or create customer
                $customer = Customer::firstOrCreate(
                    ['sap_id' => $sapId],
                    [
                        'company_name' => $data['company_name'],
                        'sales_org'    => $import->sales_org ?? '0216',
                        'currency'     => $import->entries()->where('sap_id', $sapId)->value('currency') ?? 'EUR',
                        'status'       => 'pending_invite',
                    ]
                );

                if ($isStorno) {
                    $this->points->applyStorno($customer, $data['points'], $import->id);
                } else {
                    $this->points->credit($customer, $data['points'], $import->id, $creditedAt);
                    $totalPoints += $data['points'];
                }
            }

            $import->update([
                'status'       => 'committed',
                'committed_at' => now(),
                'committed_by' => $committer->id,
                'total_points' => $totalPoints,
            ]);

            activity()
                ->causedBy($committer)
                ->performedOn($import)
                ->withProperties(['total_points' => $totalPoints, 'customer_count' => count($computed)])
                ->log('import_committed');
        });

        return $import->fresh();
    }

    /** Check if file hash already exists in committed imports. */
    public function findDuplicate(string $hash): ?SalesImport
    {
        return SalesImport::where('file_hash', $hash)
            ->where('status', 'committed')
            ->first();
    }
}
