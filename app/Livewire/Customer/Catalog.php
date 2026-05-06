<?php

declare(strict_types=1);

namespace App\Livewire\Customer;

use App\Models\Bonus;
use App\Models\BonusCategory;
use Livewire\Component;

class Catalog extends Component
{
    public string $category = '';
    public string $search = '';

    public function render()
    {
        $categories = BonusCategory::orderBy('sort_order')->get();

        $bonuses = Bonus::with(['category', 'media'])
            ->where('is_active', true)
            ->when($this->category, fn ($q) => $q->whereHas('category', fn ($q2) => $q2->where('slug', $this->category)))
            ->when($this->search, fn ($q) => $q->where('name', 'like', '%' . $this->search . '%'))
            ->orderBy('sort_order')
            ->get();

        return view('livewire.customer.catalog', compact('categories', 'bonuses'))
            ->layout('layouts.customer', ['title' => __('catalog.title')]);
    }
}
