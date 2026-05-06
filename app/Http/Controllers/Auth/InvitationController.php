<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CustomerInvitation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function show(string $token): View|RedirectResponse
    {
        $invitation = CustomerInvitation::where('token', $token)->firstOrFail();

        if (! $invitation->isValid()) {
            return redirect()->route('login')
                ->with('status', __('invitation.expired_or_used'));
        }

        return view('auth.invitation-accept', compact('invitation', 'token'));
    }

    public function accept(Request $request, string $token): RedirectResponse
    {
        $invitation = CustomerInvitation::where('token', $token)->firstOrFail();

        if (! $invitation->isValid()) {
            return redirect()->route('login')
                ->with('status', __('invitation.expired_or_used'));
        }

        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', Password::min(7), 'confirmed'],
        ]);

        $customer = $invitation->customer;

        // Create the auth user
        $user = User::create([
            'name'     => $request->name,
            'email'    => $customer->email,
            'password' => Hash::make($request->password),
        ]);
        $user->assignRole('customer');

        // Link customer → user, mark active
        $customer->update([
            'user_id' => $user->id,
            'status'  => 'active',
        ]);

        // Mark invitation used
        $invitation->update(['accepted_at' => now()]);

        auth()->login($user);

        return redirect()->route('app.dashboard');
    }
}
