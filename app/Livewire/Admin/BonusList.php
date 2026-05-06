<?php
declare(strict_types=1);
namespace App\Livewire\Admin;

use App\Models\Bonus;
use Livewire\Component;

class BonusList extends Component
{
    public string $search = '';

    public function render()
    {
        $bonuses = Bonus::with('category')
            ->when($this->search, fn($q) => $q->where('name', 'like', '%'.$this->search.'%'))
            ->orderBy('sort_order')
            ->get();

        return view('livewire.admin.bonus-list', compact('bonuses'))
            ->layout('layouts.admin', ['title' => __('admin.nav.bonuses')]);
    }
}
