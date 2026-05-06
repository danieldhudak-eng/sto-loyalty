<?php
declare(strict_types=1);
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bonus;
use Illuminate\Http\RedirectResponse;

class BonusController extends Controller
{
    public function destroy(Bonus $bonus): RedirectResponse
    {
        $bonus->clearMediaCollection('hero');
        $bonus->delete();

        return redirect()->route('admin.bonuses.index')
            ->with('success', 'Bonus bol zmazaný.');
    }
}
