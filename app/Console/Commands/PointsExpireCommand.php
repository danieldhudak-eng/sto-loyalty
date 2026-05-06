<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\PointsService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class PointsExpireCommand extends Command
{
    protected $signature = 'points:expire {--date= : Override run date (YYYY-MM-DD), defaults to today} {--dry-run : Preview without writing}';
    protected $description = 'Expire points credits past their expiry date (idempotent)';

    public function handle(PointsService $service): int
    {
        $date = $this->option('date')
            ? Carbon::parse($this->option('date'))
            : Carbon::today();

        $isDryRun = (bool) $this->option('dry-run');

        $this->info("Running points expiry for date: {$date->toDateString()}" . ($isDryRun ? ' [DRY RUN]' : ''));

        if ($isDryRun) {
            $count = \App\Models\PointsCredit::where('expires_at', '<=', $date)
                ->whereNull('expired_at')
                ->where('amount_remaining', '>', 0)
                ->count();
            $this->info("Would expire {$count} credit(s). No changes written.");
            return self::SUCCESS;
        }

        $expired = $service->expireCredits($date);
        $this->info("Expired {$expired} credit(s).");

        return self::SUCCESS;
    }
}
