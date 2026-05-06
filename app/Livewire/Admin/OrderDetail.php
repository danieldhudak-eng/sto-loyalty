<?php
declare(strict_types=1);
namespace App\Livewire\Admin;

use App\Models\Order;
use Livewire\Component;

class OrderDetail extends Component
{
    public Order $order;
    public string $newStatus = '';
    public string $note = '';
    public string $declinedReason = '';

    public function mount(Order $order): void
    {
        $this->order = $order;
    }

    public function updateStatus(): void
    {
        $this->validate([
            'newStatus' => ['required', 'string'],
            'note' => ['nullable', 'string', 'max:1000'],
            'declinedReason' => ['required_if:newStatus,declined', 'nullable', 'string', 'max:1000'],
        ]);

        if (! $this->order->canTransitionTo($this->newStatus)) {
            $this->addError('newStatus', __('admin.orders.invalid_transition'));
            return;
        }

        $updates = ['status' => $this->newStatus];

        if ($this->note) $updates['admin_note'] = $this->note;
        if ($this->newStatus === 'declined') {
            $updates['declined_reason'] = $this->declinedReason;
            $updates['declined_at'] = now();
            // Refund points
            app(\App\Services\PointsService::class)->refund($this->order);
        }
        if ($this->newStatus === 'accepted') $updates['accepted_at'] = now();
        if ($this->newStatus === 'delivered') $updates['delivered_at'] = now();

        $this->order->update($updates);

        activity()->causedBy(auth()->user())->performedOn($this->order)
            ->withProperties(['old_status' => $this->order->getOriginal('status'), 'new_status' => $this->newStatus, 'note' => $this->note])
            ->log('order_status_changed');

        $this->note = '';
        $this->declinedReason = '';
        $this->newStatus = '';
        session()->flash('success', __('admin.orders.status_changed'));
        $this->order->refresh();
    }

    public function render()
    {
        $this->order->load(['customer', 'bonus.media', 'pointsSpend', 'refundCredit']);
        return view('livewire.admin.order-detail', ['order' => $this->order])
            ->layout('layouts.admin', ['title' => 'Objednávka #' . $this->order->id]);
    }
}
