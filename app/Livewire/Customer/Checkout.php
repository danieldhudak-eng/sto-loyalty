<?php

declare(strict_types=1);

namespace App\Livewire\Customer;

use App\Exceptions\InsufficientBalanceException;
use App\Models\Bonus;
use App\Models\Order;
use App\Services\PointsService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Checkout extends Component
{
    public string $slug;
    public ?string $selectedVariant = null;
    public string $note = '';

    public function mount(string $slug): void
    {
        $this->slug = $slug;

        $bonus = Bonus::where('slug', $slug)->firstOrFail();

        if ($bonus->isDigital()) {
            $customer = auth()->user()->customer;
            $existing = $customer?->orders()
                ->where('bonus_id', $bonus->id)
                ->whereNotIn('status', ['declined'])
                ->latest()
                ->first();

            if ($existing) {
                $this->redirect(route('app.content.show', $existing), navigate: false);
            }
        }
    }

    public function selectVariant(string $size): void
    {
        $this->selectedVariant = ($this->selectedVariant === $size) ? null : $size;
        $this->resetErrorBag(['variant', 'stock']);
    }

    public function placeOrder(): void
    {
        $bonus    = Bonus::where('slug', $this->slug)->firstOrFail();
        $customer = auth()->user()->customer;
        $isDigital = $bonus->isDigital();

        // Re-check double purchase for digital at submit time
        if ($isDigital) {
            $existing = $customer->orders()
                ->where('bonus_id', $bonus->id)
                ->whereNotIn('status', ['declined'])
                ->latest()
                ->first();

            if ($existing) {
                $this->redirect(route('app.content.show', $existing), navigate: false);
                return;
            }
        }

        if ($bonus->hasVariants()) {
            if (! $this->selectedVariant) {
                $this->addError('variant', __('checkout.select_size'));
                return;
            }
            if (($bonus->variants[$this->selectedVariant] ?? 0) <= 0) {
                $this->addError('stock', __('checkout.out_of_stock_size'));
                return;
            }
        } elseif (! $bonus->isInStock()) {
            $this->addError('stock', __('checkout.out_of_stock_size'));
            return;
        }

        $createdOrder = null;

        try {
            DB::transaction(function () use ($bonus, $customer, $isDigital, &$createdOrder) {
                $order = Order::create([
                    'customer_id'      => $customer->id,
                    'bonus_id'         => $bonus->id,
                    'status'           => $isDigital ? 'accepted' : 'pending',
                    'accepted_at'      => $isDigital ? now() : null,
                    'variant_selected' => $this->selectedVariant,
                    'quantity'         => 1,
                    'delivery_address' => $isDigital ? null : $customer->delivery_address,
                ]);

                $spend = app(PointsService::class)->spendForOrder($customer, $order, $bonus->cost_points);
                $order->update(['points_spend_id' => $spend->id]);

                if ($bonus->hasVariants() && $this->selectedVariant) {
                    $variants                         = $bonus->variants;
                    $variants[$this->selectedVariant] = max(0, ($variants[$this->selectedVariant] ?? 0) - 1);
                    $bonus->update(['variants' => $variants]);
                } else {
                    $bonus->decrement('stock');
                }

                activity()
                    ->causedBy(auth()->user())
                    ->performedOn($order)
                    ->withProperties(['cost_points' => $bonus->cost_points, 'variant' => $this->selectedVariant])
                    ->log('order_placed');

                $createdOrder = $order;
            });

            if ($isDigital) {
                $this->redirect(route('app.content.show', $createdOrder), navigate: false);
            } else {
                session()->flash('success', 'Objednávka bola úspešne podaná.');
                $this->redirect(route('app.orders'), navigate: false);
            }
        } catch (InsufficientBalanceException $e) {
            $this->addError('balance', __('checkout.insufficient_balance', ['balance' => number_format($e->balance)]));
        }
    }

    public function render()
    {
        $bonus    = Bonus::with(['category', 'media'])->where('slug', $this->slug)->firstOrFail();
        $customer = auth()->user()->customer;

        return view('livewire.customer.checkout', compact('bonus', 'customer'))
            ->layout('layouts.customer', ['title' => __('checkout.title')]);
    }
}
