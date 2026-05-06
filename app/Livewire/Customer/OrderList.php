<?php

declare(strict_types=1);

namespace App\Livewire\Customer;

use Livewire\Component;

class OrderList extends Component
{
    public string $filter = '';

    public function render()
    {
        $customer = auth()->user()->customer;

        $orders = $customer->orders()
            ->with(['bonus.media', 'pointsSpend'])
            ->when($this->filter, fn ($q) => $q->where('status', $this->filter))
            ->latest()
            ->get();

        $counts = $customer->orders()
            ->selectRaw('status, count(*) as cnt')
            ->groupBy('status')
            ->pluck('cnt', 'status');

        $total = $counts->sum();

        return view('livewire.customer.order-list', compact('orders', 'counts', 'total'))
            ->layout('layouts.customer', ['title' => __('orders.title')]);
    }
}
