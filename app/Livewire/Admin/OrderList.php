<?php
declare(strict_types=1);
namespace App\Livewire\Admin;

use App\Models\Order;
use Livewire\Component;
use Livewire\WithPagination;

class OrderList extends Component
{
    use WithPagination;

    public string $status = '';
    public string $search = '';

    public function updatingStatus(): void { $this->resetPage(); }
    public function updatingSearch(): void { $this->resetPage(); }

    public function render()
    {
        $orders = Order::with(['customer', 'bonus', 'pointsSpend'])
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->when($this->search, fn($q) => $q->whereHas('customer', fn($q2) =>
                $q2->where('company_name', 'like', '%'.$this->search.'%')
                   ->orWhere('sap_id', 'like', '%'.$this->search.'%')
            ))
            ->latest()
            ->paginate(25);

        $counts = Order::selectRaw('status, count(*) as cnt')
            ->groupBy('status')
            ->pluck('cnt', 'status');

        return view('livewire.admin.order-list', compact('orders', 'counts'))
            ->layout('layouts.admin', ['title' => __('admin.orders.title')]);
    }
}
