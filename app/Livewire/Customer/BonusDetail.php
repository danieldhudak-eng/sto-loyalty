<?php

declare(strict_types=1);

namespace App\Livewire\Customer;

use App\Models\Bonus;
use Livewire\Component;

class BonusDetail extends Component
{
    public string $slug;
    public ?string $selectedVariant = null;

    public function mount(string $slug): void
    {
        $this->slug = $slug;
    }

    public function selectVariant(string $size): void
    {
        $this->selectedVariant = ($this->selectedVariant === $size) ? null : $size;
    }

    public function render()
    {
        $bonus    = Bonus::with(['category', 'media'])->where('slug', $this->slug)->firstOrFail();
        $customer = auth()->user()->customer;

        $existingOrder = null;
        if ($bonus->isDigital() && $customer) {
            $existingOrder = $customer->orders()
                ->where('bonus_id', $bonus->id)
                ->whereNotIn('status', ['declined'])
                ->latest()
                ->first();
        }

        return view('livewire.customer.bonus-detail', compact('bonus', 'customer', 'existingOrder'))
            ->layout('layouts.customer', ['title' => $bonus->name]);
    }
}
