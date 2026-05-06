<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\InsufficientBalanceException;
use App\Models\Customer;
use App\Models\Order;
use App\Models\PointsConsumption;
use App\Models\PointsCredit;
use App\Models\PointsExpiryLog;
use App\Models\PointsSpend;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PointsService
{
    /**
     * Credit points to a customer from a SAP import.
     * Call inside the import commit transaction.
     */
    public function credit(
        Customer $customer,
        int $amount,
        int $salesImportId,
        string $creditedAt,
    ): PointsCredit {
        $expiresAt = Carbon::parse($creditedAt)->addYear();

        return PointsCredit::create([
            'customer_id'     => $customer->id,
            'sales_import_id' => $salesImportId,
            'amount_initial'  => $amount,
            'amount_remaining' => $amount,
            'credited_at'     => $creditedAt,
            'expires_at'      => $expiresAt,
            'source'          => 'import',
            'source_ref'      => (string) $salesImportId,
        ]);
    }

    /**
     * Spend points for an order using FIFO.
     * Must be called inside DB::transaction() with SELECT ... FOR UPDATE already acquired.
     *
     * @throws InsufficientBalanceException
     */
    public function spendForOrder(Customer $customer, Order $order, int $amount): PointsSpend
    {
        return DB::transaction(function () use ($customer, $order, $amount) {
            // Lock credits FIFO (oldest expires_at first) — prevents concurrent double-spend
            $credits = PointsCredit::where('customer_id', $customer->id)
                ->where('amount_remaining', '>', 0)
                ->where('expires_at', '>', now())
                ->whereNull('expired_at')
                ->orderBy('expires_at')
                ->lockForUpdate()
                ->get();

            $balance = $credits->sum('amount_remaining');

            if ($balance < $amount) {
                throw new InsufficientBalanceException($balance, $amount);
            }

            $spend = PointsSpend::create([
                'customer_id' => $customer->id,
                'order_id'    => $order->id,
                'amount'      => $amount,
                'type'        => 'order',
            ]);

            $this->consumeFifo($spend, $credits->all(), $amount);

            return $spend;
        });
    }

    /**
     * Apply storno (negative SAP row) as a spend.
     * Balance floors at 0 — any excess is logged and discarded.
     * Called inside import commit transaction.
     */
    public function applyStorno(
        Customer $customer,
        int $amount,
        int $salesImportId,
    ): ?PointsSpend {
        $credits = PointsCredit::where('customer_id', $customer->id)
            ->where('amount_remaining', '>', 0)
            ->where('expires_at', '>', now())
            ->whereNull('expired_at')
            ->orderBy('expires_at')
            ->lockForUpdate()
            ->get();

        $balance = $credits->sum('amount_remaining');

        // Floor at 0
        $toConsume = min($amount, $balance);

        if ($toConsume <= 0) {
            Log::warning("Storno for customer {$customer->id}: amount {$amount} exceeds balance {$balance}. Flooring to 0.");
            activity()
                ->causedBy(null)
                ->performedOn($customer)
                ->withProperties(['storno_amount' => $amount, 'balance' => $balance, 'sales_import_id' => $salesImportId])
                ->log('storno_floor_warning');

            return null;
        }

        $spend = PointsSpend::create([
            'customer_id'     => $customer->id,
            'order_id'        => null,
            'amount'          => $toConsume,
            'type'            => 'storno',
            'sales_import_id' => $salesImportId,
        ]);

        $this->consumeFifo($spend, $credits->all(), $toConsume);

        return $spend;
    }

    /**
     * Issue a refund credit after an order is declined.
     * Creates a NEW credit with fresh 12-month expiry — does NOT un-consume originals.
     */
    public function refund(Order $order): PointsCredit
    {
        $originalSpend = $order->pointsSpend;
        $amount        = $originalSpend?->amount ?? 0;

        $credit = PointsCredit::create([
            'customer_id'      => $order->customer_id,
            'sales_import_id'  => null,
            'amount_initial'   => $amount,
            'amount_remaining' => $amount,
            'credited_at'      => now(),
            'expires_at'       => now()->addYear(),
            'source'           => 'refund',
            'source_ref'       => (string) $order->id,
        ]);

        $order->update(['refund_credit_id' => $credit->id]);

        return $credit;
    }

    /**
     * Manual admin adjustment (positive or negative).
     * Positive: creates a credit. Negative: applies FIFO spend floored at 0.
     */
    public function manualAdjustment(Customer $customer, int $amount, string $note, int $adminId): void
    {
        DB::transaction(function () use ($customer, $amount, $note, $adminId) {
            if ($amount > 0) {
                PointsCredit::create([
                    'customer_id'      => $customer->id,
                    'sales_import_id'  => null,
                    'amount_initial'   => $amount,
                    'amount_remaining' => $amount,
                    'credited_at'      => now(),
                    'expires_at'       => now()->addYear(),
                    'source'           => 'manual_adjustment',
                    'note'             => $note,
                ]);
            } else {
                $deduct = abs($amount);
                $credits = PointsCredit::where('customer_id', $customer->id)
                    ->where('amount_remaining', '>', 0)
                    ->where('expires_at', '>', now())
                    ->whereNull('expired_at')
                    ->orderBy('expires_at')
                    ->lockForUpdate()
                    ->get();

                $toConsume = min($deduct, $credits->sum('amount_remaining'));

                if ($toConsume > 0) {
                    $spend = PointsSpend::create([
                        'customer_id' => $customer->id,
                        'amount'      => $toConsume,
                        'type'        => 'manual_debit',
                    ]);
                    $this->consumeFifo($spend, $credits->all(), $toConsume);
                }
            }
        });
    }

    /**
     * Run expiry for a specific date. Idempotent via UNIQUE(credit_id, run_date).
     * Returns number of credits expired.
     */
    public function expireCredits(Carbon $runDate): int
    {
        $expired = 0;

        $credits = PointsCredit::where('expires_at', '<=', $runDate)
            ->whereNull('expired_at')
            ->where('amount_remaining', '>', 0)
            ->get();

        foreach ($credits as $credit) {
            // Skip if already logged for this run_date (idempotency)
            $alreadyLogged = PointsExpiryLog::where('points_credit_id', $credit->id)
                ->where('run_date', $runDate->toDateString())
                ->exists();

            if ($alreadyLogged) {
                continue;
            }

            DB::transaction(function () use ($credit, $runDate) {
                $amount = $credit->amount_remaining;

                $spend = PointsSpend::create([
                    'customer_id' => $credit->customer_id,
                    'amount'      => $amount,
                    'type'        => 'expiry',
                ]);

                PointsConsumption::create([
                    'points_spend_id'  => $spend->id,
                    'points_credit_id' => $credit->id,
                    'amount'           => $amount,
                ]);

                $credit->update([
                    'amount_remaining' => 0,
                    'expired_at'       => $runDate,
                ]);

                PointsExpiryLog::create([
                    'points_credit_id' => $credit->id,
                    'points_spend_id'  => $spend->id,
                    'expired_amount'   => $amount,
                    'run_date'         => $runDate->toDateString(),
                    'expired_at'       => $runDate,
                ]);
            });

            $expired++;
        }

        return $expired;
    }

    /**
     * Core FIFO consumption: distribute $amount across credits oldest-first.
     *
     * @param  PointsCredit[]  $credits  Already locked, ordered by expires_at ASC
     */
    private function consumeFifo(PointsSpend $spend, array $credits, int $amount): void
    {
        $remaining = $amount;

        foreach ($credits as $credit) {
            if ($remaining <= 0) {
                break;
            }

            $consume = min($remaining, $credit->amount_remaining);

            PointsConsumption::create([
                'points_spend_id'  => $spend->id,
                'points_credit_id' => $credit->id,
                'amount'           => $consume,
            ]);

            $credit->decrement('amount_remaining', $consume);
            $remaining -= $consume;
        }
    }
}
