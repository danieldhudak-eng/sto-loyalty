<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SalesImport;
use App\Services\ImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ImportController extends Controller
{
    public function __construct(private readonly ImportService $service) {}

    public function upload(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx', 'max:20480'],
        ]);

        $file = $request->file('file');
        $hash = hash_file('sha256', $file->getPathname());

        // Duplicate check — warn but allow if admin explicitly confirms
        $duplicate = $this->service->findDuplicate($hash);
        if ($duplicate && ! $request->boolean('confirm_duplicate')) {
            return redirect()->route('admin.imports.index')
                ->with('duplicate_import_id', $duplicate->id)
                ->with('upload_hash', $hash)
                ->with('upload_filename', $file->getClientOriginalName());
        }

        try {
            $import = $this->service->upload($file, auth()->user());
        } catch (\RuntimeException $e) {
            return redirect()->route('admin.imports.index')
                ->withErrors(['file' => $e->getMessage()]);
        }

        return redirect()->route('admin.imports.preview', $import);
    }

    public function commit(Request $request, SalesImport $import): RedirectResponse
    {
        if ($import->status !== 'previewed') {
            return redirect()->route('admin.imports.index')
                ->withErrors(['import' => 'Import nemožno potvrdiť v tomto stave.']);
        }

        $this->service->commit($import, auth()->user());

        return redirect()->route('admin.imports.index')
            ->with('success', __('import.success', [
                'points'    => number_format((int) $import->fresh()->total_points),
                'customers' => $import->fresh()->customer_count,
            ]));
    }

    public function revert(SalesImport $import): RedirectResponse
    {
        abort(501, 'Revert bude implementovaný v M4.');
    }
}
