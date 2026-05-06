<?php
declare(strict_types=1);
namespace App\Livewire\Admin;

use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;

class CustomerList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';

    public function updatingSearch(): void { $this->resetPage(); }

    public function render()
    {
        $customers = Customer::with(['user'])
            ->withCount('orders')
            ->when($this->search, fn($q) => $q->where('company_name', 'like', '%'.$this->search.'%')
                ->orWhere('sap_id', 'like', '%'.$this->search.'%'))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(25);

        return view('livewire.admin.customer-list', compact('customers'))
            ->layout('layouts.admin', ['title' => __('admin.customers.title')]);
    }
}
