<?php
declare(strict_types=1);
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerInvitation;
use App\Services\PointsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    public function invite(Customer $customer): RedirectResponse
    {
        // Invalidate old pending invitations
        $customer->invitations()->whereNull('accepted_at')->update(['expires_at' => now()]);

        $invitation = CustomerInvitation::create([
            'customer_id'    => $customer->id,
            'token'          => Str::random(48),
            'expires_at'     => now()->addDays(7),
            'sent_by_admin_id' => auth()->id(),
        ]);

        // TODO: send invitation email in M5
        // For now just log
        activity()->causedBy(auth()->user())->performedOn($customer)
            ->withProperties(['invitation_id' => $invitation->id, 'token' => $invitation->token])
            ->log('invitation_sent');

        return back()->with('success', __('admin.customers.invited') . ' (token: ' . $invitation->token . ')');
    }

    public function adjust(Request $request, Customer $customer, PointsService $points): RedirectResponse
    {
        $request->validate([
            'amount' => ['required', 'integer', 'not_in:0'],
            'note'   => ['required', 'string', 'max:500'],
        ]);

        $points->manualAdjustment(
            $customer,
            (int) $request->input('amount'),
            $request->input('note'),
            auth()->id(),
        );

        return back()->with('success', 'Body boli upravené.');
    }
}
