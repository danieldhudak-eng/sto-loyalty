<?php

declare(strict_types=1);

namespace App\Livewire\Customer;

use App\Models\Order;
use Livewire\Component;

class OrderDetail extends Component
{
    public Order $order;

    public function mount(Order $order): void
    {
        abort_if($order->customer_id !== auth()->user()->customer?->id, 403);
        $this->order = $order;
    }

    public function render()
    {
        $this->order->load(['bonus.media', 'bonus.category', 'pointsSpend', 'refundCredit']);

        return view('livewire.customer.order-detail', ['order' => $this->order])
            ->layout('layouts.customer', ['title' => $this->order->bonus?->name ?? 'Objednávka']);
    }
}
