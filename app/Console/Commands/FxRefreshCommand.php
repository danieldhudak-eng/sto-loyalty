<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\EcbFxService;
use Illuminate\Console\Command;

class FxRefreshCommand extends Command
{
    protected $signature = 'fx:refresh';
    protected $description = 'Download ECB reference rates and upsert into fx_rates table';

    public function handle(EcbFxService $service): int
    {
        $this->info('Fetching ECB FX rates...');
        $count = $service->refresh();
        $this->info("Done. {$count} rates upserted.");

        return self::SUCCESS;
    }
}
