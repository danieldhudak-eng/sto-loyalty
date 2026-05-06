<?php

declare(strict_types=1);

namespace App\Services;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Parses a SAP BI Excel export into a normalized structure.
 *
 * Real file quirks (SK_Sales_2026-03.xlsx):
 * - Sheet[0] = _com.sap.ip.bi.xl.hiddensheet → skip, always use sheet named "List1"
 * - Row 1: E1 contains "Gross Sales\n003.2026-003.2026" → period = YYYY-MM
 * - Row 2: Column headers (Sales Organization | | Customer | | CZK | ...)
 * - Row 3+: Data; A = Sales Org (blank after first row for same org → forward-fill)
 * - Last row: C = "Result" with grand total → skip
 * - Amounts: float with . decimal separator, may be negative (storno)
 */
class SapImportParser
{
    public readonly string $period;   // YYYY-MM
    public readonly string $currency; // CZK or EUR
    public readonly string $salesOrg; // e.g. 0216

    /** @var list<ParsedRow> */
    public readonly array $rows;

    /** @var list<string> parse errors/warnings */
    public readonly array $errors;

    public function parse(string $filePath): void
    {
        $spreadsheet = IOFactory::load($filePath);

        $sheet = $this->findDataSheet($spreadsheet);

        $this->parseMeta($sheet);
        $this->parseRows($sheet);
    }

    private function findDataSheet(\PhpOffice\PhpSpreadsheet\Spreadsheet $spreadsheet): Worksheet
    {
        // Prefer "List1"; fall back to first non-hidden sheet
        foreach ($spreadsheet->getSheetNames() as $name) {
            if (str_starts_with($name, '_com.sap')) {
                continue;
            }
            return $spreadsheet->getSheetByName($name);
        }

        return $spreadsheet->getActiveSheet();
    }

    private function parseMeta(Worksheet $sheet): void
    {
        // Period: E1 contains e.g. "Gross Sales\n003.2026-003.2026"
        $e1 = (string) $sheet->getCell('E1')->getValue();
        preg_match('/(\d{3})\.(\d{4})/', $e1, $m);
        $month = isset($m[1]) ? (int) $m[1] : 0;
        $year  = isset($m[2]) ? (int) $m[2] : 0;
        $this->period = sprintf('%04d-%02d', $year, $month);

        // Currency: E2
        $this->currency = trim((string) $sheet->getCell('E2')->getValue()) ?: 'EUR';

        // Sales Org: A3 (first data row)
        $this->salesOrg = trim((string) $sheet->getCell('A3')->getValue());
    }

    private function parseRows(Worksheet $sheet): void
    {
        $rows   = [];
        $errors = [];
        $lastSalesOrg = $this->salesOrg;
        $maxRow = $sheet->getHighestRow();
        $rowNum = 0;

        for ($r = 3; $r <= $maxRow; $r++) {
            $sapId    = trim((string) $sheet->getCell('C' . $r)->getValue());
            $name     = trim((string) $sheet->getCell('D' . $r)->getValue());
            $rawA     = trim((string) $sheet->getCell('A' . $r)->getValue());
            $rawAmount = $sheet->getCell('E' . $r)->getValue();

            // Skip result/total row
            if ($sapId === 'Result' || $sapId === '') {
                continue;
            }

            // Forward-fill Sales Org
            if ($rawA !== '') {
                $lastSalesOrg = $rawA;
            }

            // Normalize amount — SAP uses . as decimal separator
            $amountStr = str_replace([' ', "\xc2\xa0"], '', (string) $rawAmount);
            $amountStr = str_replace(',', '.', $amountStr);

            if (! is_numeric($amountStr)) {
                $errors[] = "Row {$r}: non-numeric amount '{$rawAmount}' for SAP ID {$sapId} — skipped.";
                continue;
            }

            $rowNum++;
            $rows[] = new ParsedRow(
                rowNumber: $r,
                salesOrg: $lastSalesOrg,
                sapId: $sapId,
                companyName: $name,
                currency: $this->currency,
                grossAmount: $amountStr,
                isStorno: (float) $amountStr < 0,
            );
        }

        $this->rows   = $rows;
        $this->errors = $errors;
    }

    /**
     * Aggregate rows per customer, convert to EUR (if CZK), apply single floor.
     * Returns array of [sap_id => int points] plus negative amounts for storno.
     *
     * @param  string  $rateToEur  CZK per 1 EUR (e.g. "25.182000")
     * @return array<string, array{points: int, gross_eur: string, is_storno: bool, company_name: string}>
     */
    public function computePoints(string $rateToEur): array
    {
        // Separate positives and negatives per customer
        $positives = [];
        $negatives = [];

        foreach ($this->rows as $row) {
            $amount = BigDecimal::of($row->grossAmount);
            if ($row->isStorno) {
                $negatives[$row->sapId][] = ['amount' => $amount->abs(), 'row' => $row];
            } else {
                $positives[$row->sapId][] = ['amount' => $amount, 'row' => $row];
            }
        }

        $result = [];

        // Process positives — aggregate per customer, one floor at the end
        foreach ($positives as $sapId => $entries) {
            $totalCurrency = BigDecimal::zero();
            $companyName   = '';
            foreach ($entries as $entry) {
                $totalCurrency = $totalCurrency->plus($entry['amount']);
                $companyName   = $entry['row']->companyName;
            }

            $totalEur = $this->currency === 'EUR'
                ? $totalCurrency
                : $totalCurrency->dividedBy($rateToEur, 6, RoundingMode::DOWN);

            // Single floor at the end (per INITIAL.md non-negotiable #5)
            $points = (int) $totalEur->toScale(0, RoundingMode::DOWN)->toInt();

            $result[$sapId] = [
                'points'       => $points,
                'gross_eur'    => (string) $totalEur,
                'is_storno'    => false,
                'company_name' => $companyName,
            ];
        }

        // Process negatives (storno) — separate entries
        foreach ($negatives as $sapId => $entries) {
            $totalCurrency = BigDecimal::zero();
            $companyName   = '';
            foreach ($entries as $entry) {
                $totalCurrency = $totalCurrency->plus($entry['amount']);
                $companyName   = $entry['row']->companyName;
            }

            $totalEur = $this->currency === 'EUR'
                ? $totalCurrency
                : $totalCurrency->dividedBy($rateToEur, 6, RoundingMode::DOWN);

            $points = (int) $totalEur->toScale(0, RoundingMode::DOWN)->toInt();

            $key = $sapId . '_storno';
            $result[$key] = [
                'points'       => $points,
                'gross_eur'    => (string) $totalEur->negated(),
                'is_storno'    => true,
                'sap_id'       => $sapId,
                'company_name' => $companyName,
            ];
        }

        return $result;
    }
}

final readonly class ParsedRow
{
    public function __construct(
        public int $rowNumber,
        public string $salesOrg,
        public string $sapId,
        public string $companyName,
        public string $currency,
        public string $grossAmount,
        public bool $isStorno,
    ) {}
}
