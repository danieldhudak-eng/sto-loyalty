<?php
declare(strict_types=1);
namespace App\Livewire\Admin;

use App\Models\FxRate;
use Livewire\Component;

class FxRates extends Component
{
    private const EU_CURRENCIES = ['BGN', 'CZK', 'DKK', 'HUF', 'PLN', 'RON', 'SEK'];

    public function render()
    {
        $rates = FxRate::whereIn('currency', self::EU_CURRENCIES)
            ->orderByDesc('rate_date')
            ->orderBy('currency')
            ->get();

        return view('livewire.admin.fx-rates', compact('rates'))
            ->layout('layouts.admin', ['title' => __('admin.nav.fx_rates')]);
    }
}
