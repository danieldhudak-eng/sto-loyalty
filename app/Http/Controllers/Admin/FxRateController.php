<?php
declare(strict_types=1);
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\EcbFxService;
use Illuminate\Http\RedirectResponse;

class FxRateController extends Controller
{
    public function refresh(EcbFxService $service): RedirectResponse
    {
        try {
            $count = $service->refresh();
            return redirect()->route('admin.fx.index')
                ->with('success', "Kurzy boli aktualizované. {$count} záznamov.");
        } catch (\Throwable $e) {
            return redirect()->route('admin.fx.index')
                ->withErrors(['refresh' => 'Chyba pri aktualizácii kurzov: ' . $e->getMessage()]);
        }
    }
}
