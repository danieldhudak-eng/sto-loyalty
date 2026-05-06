<?php
declare(strict_types=1);
namespace App\Livewire\Admin;

use App\Models\SalesImport;
use Livewire\Component;

class ImportPreview extends Component
{
    public SalesImport $import;

    public function mount(SalesImport $import): void
    {
        $this->import = $import;
    }

    public function render()
    {
        $this->import->load(['entries', 'uploadedBy']);

        // Group entries by sap_id to show aggregated view
        $entries = $this->import->entries()->orderBy('company_name')->get();

        return view('livewire.admin.import-preview', ['import' => $this->import, 'entries' => $entries])
            ->layout('layouts.admin', ['title' => __('import.preview.title')]);
    }
}
