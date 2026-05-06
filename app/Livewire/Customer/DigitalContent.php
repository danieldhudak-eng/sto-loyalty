<?php

declare(strict_types=1);

namespace App\Livewire\Customer;

use App\Models\Order;
use Livewire\Component;

class DigitalContent extends Component
{
    public Order $order;

    public function mount(Order $order): void
    {
        $customer = auth()->user()?->customer;

        abort_if($order->customer_id !== $customer?->id, 403);
        abort_if(! $order->bonus?->isDigital(), 404);
        abort_if(! in_array($order->status, ['accepted', 'downloaded']), 403);

        $this->order = $order;
    }

    public function render()
    {
        $order = $this->order->load(['bonus.category', 'bonus.media', 'pointsSpend']);

        return view('livewire.customer.digital-content', compact('order'))
            ->layout('layouts.customer', ['title' => $order->bonus->name]);
    }
}
