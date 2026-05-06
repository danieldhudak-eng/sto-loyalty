<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\InvitationController;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use Illuminate\Support\Facades\Route;

// ─── Public ──────────────────────────────────────────────────────────────────

Route::get('/', fn () => redirect()->route('login'))->name('home');

// Invitation accept flow (no auth required)
Route::get('/invitation/{token}', [InvitationController::class, 'show'])
    ->name('invitation.show');
Route::post('/invitation/{token}/accept', [InvitationController::class, 'accept'])
    ->name('invitation.accept');

// Password forgot — out of scope v1
Route::get('/password/forgot', fn () => abort(503, 'Obnova hesla nie je dostupná v tejto verzii.'))
    ->name('password.request');

// ─── Customer (/app) ─────────────────────────────────────────────────────────

Route::middleware(['auth', 'role:customer'])->prefix('app')->name('app.')->group(function () {
    Route::redirect('/', '/app/dashboard')->name('index');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/catalog', \App\Livewire\Customer\Catalog::class)->name('catalog');
    Route::get('/catalog/{slug}', \App\Livewire\Customer\BonusDetail::class)->name('bonus.show');

    Route::get('/checkout/{slug}', \App\Livewire\Customer\Checkout::class)->name('checkout');

    Route::get('/orders', \App\Livewire\Customer\OrderList::class)->name('orders');
    Route::get('/orders/{order}', \App\Livewire\Customer\OrderDetail::class)->name('orders.show');
    Route::get('/orders/{order}/download', [\App\Http\Controllers\Customer\OrderDownloadController::class, 'download'])
        ->name('orders.download');
    Route::get('/orders/{order}/stream', [\App\Http\Controllers\Customer\OrderDownloadController::class, 'stream'])
        ->name('orders.stream');
    Route::get('/profile', \App\Livewire\Customer\Profile::class)->name('profile');
    Route::get('/content/{order}', \App\Livewire\Customer\DigitalContent::class)->name('content.show');
});

// ─── Admin (/admin) ──────────────────────────────────────────────────────────

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard')->name('index');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // SAP Imports
    Route::get('/imports', \App\Livewire\Admin\ImportList::class)->name('imports.index');
    Route::post('/imports', [\App\Http\Controllers\Admin\ImportController::class, 'upload'])->name('imports.upload');
    Route::get('/imports/{import}/preview', \App\Livewire\Admin\ImportPreview::class)->name('imports.preview');
    Route::post('/imports/{import}/commit', [\App\Http\Controllers\Admin\ImportController::class, 'commit'])->name('imports.commit');
    Route::post('/imports/{import}/revert', [\App\Http\Controllers\Admin\ImportController::class, 'revert'])->name('imports.revert');

    // Orders
    Route::get('/orders', \App\Livewire\Admin\OrderList::class)->name('orders.index');
    Route::get('/orders/{order}', \App\Livewire\Admin\OrderDetail::class)->name('orders.show');
    Route::patch('/orders/{order}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.status');

    // Customers
    Route::get('/customers', \App\Livewire\Admin\CustomerList::class)->name('customers.index');
    Route::get('/customers/{customer}', \App\Livewire\Admin\CustomerDetail::class)->name('customers.show');
    Route::post('/customers/{customer}/invite', [\App\Http\Controllers\Admin\CustomerController::class, 'invite'])->name('customers.invite');
    Route::post('/customers/{customer}/adjust', [\App\Http\Controllers\Admin\CustomerController::class, 'adjust'])->name('customers.adjust');

    // Bonuses
    Route::get('/bonuses', \App\Livewire\Admin\BonusList::class)->name('bonuses.index');
    Route::get('/bonuses/create', \App\Livewire\Admin\BonusForm::class)->name('bonuses.create');
    Route::get('/bonuses/{bonus}/edit', \App\Livewire\Admin\BonusForm::class)->name('bonuses.edit');
    Route::delete('/bonuses/{bonus}', [\App\Http\Controllers\Admin\BonusController::class, 'destroy'])->name('bonuses.destroy');

    // FX rates
    Route::get('/fx-rates', \App\Livewire\Admin\FxRates::class)->name('fx.index');
    Route::post('/fx-rates/refresh', [\App\Http\Controllers\Admin\FxRateController::class, 'refresh'])->name('fx.refresh');

    // Audit log
    Route::get('/audit', \App\Livewire\Admin\AuditLog::class)->name('audit.index');
});
