<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Ensure core roles exist (idempotent — safe to call on every boot in dev)
        if ($this->app->runningInConsole() === false && ! $this->app->runningUnitTests()) {
            return;
        }
    }
}
