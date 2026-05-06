<?php
declare(strict_types=1);
namespace App\Livewire\Admin;

use App\Models\SalesImport;
use Livewire\Component;
use Livewire\WithFileUploads;

class ImportList extends Component
{
    use WithFileUploads;

    public $file = null;
    public bool $confirmDuplicate = false;
    public ?int $duplicateImportId = null;
    public ?string $uploadHash = null;
    public ?string $uploadFilename = null;

    public function mount(): void
    {
        // Pull duplicate warning from session (set by ImportController after redirect)
        if (session()->has('duplicate_import_id')) {
            $this->duplicateImportId = session('duplicate_import_id');
            $this->uploadHash = session('upload_hash');
            $this->uploadFilename = session('upload_filename');
        }
    }

    public function render()
    {
        $imports = SalesImport::with('uploadedBy')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('livewire.admin.import-list', compact('imports'))
            ->layout('layouts.admin', ['title' => __('admin.nav.imports')]);
    }
}
