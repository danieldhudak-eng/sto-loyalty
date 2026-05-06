<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class FxRate extends Model
{
    protected $fillable = ['currency', 'rate_date', 'rate_to_eur', 'source'];

    protected function casts(): array
    {
        return [
            'rate_date'   => 'date',
            'rate_to_eur' => 'decimal:6',
        ];
    }

    /**
     * Find the ECB rate for the first day of a given month (YYYY-MM).
     * Uses <= lookup because ECB doesn't publish on weekends/holidays.
     */
    public static function forPeriod(string $period, string $currency = 'CZK'): ?self
    {
        $firstOfMonth = Carbon::parse($period . '-01')->toDateString();

        return static::where('currency', $currency)
            ->where('rate_date', '<=', $firstOfMonth)
            ->orderByDesc('rate_date')
            ->first();
    }
}
