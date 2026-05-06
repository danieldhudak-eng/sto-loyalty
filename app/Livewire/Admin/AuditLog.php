<?php
declare(strict_types=1);
namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

class AuditLog extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch(): void { $this->resetPage(); }

    public function render()
    {
        $activities = Activity::with(['causer', 'subject'])
            ->when($this->search, fn($q) => $q->where('description', 'like', '%'.$this->search.'%'))
            ->latest()
            ->paginate(30);

        return view('livewire.admin.audit-log', compact('activities'))
            ->layout('layouts.admin', ['title' => __('admin.nav.audit')]);
    }
}
