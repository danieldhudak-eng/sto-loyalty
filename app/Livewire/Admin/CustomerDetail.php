<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\Customer;
use App\Services\PointsService;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class CustomerDetail extends Component
{
    public Customer $customer;

    // Points adjustment
    public int $adjustAmount = 0;
    public string $adjustNote = '';

    // Profile edit (company name + user name)
    public bool $editingProfile = false;
    public string $editCompanyName = '';
    public string $editUserName = '';

    // Address edit
    public bool $editingAddress = false;
    public string $addrStreet  = '';
    public string $addrCity    = '';
    public string $addrZip     = '';
    public string $addrCountry = '';

    // Password reset
    public bool $editingPassword = false;
    public string $newPassword = '';
    public string $newPasswordConfirmation = '';

    public function mount(Customer $customer): void
    {
        $this->customer = $customer;
        $this->syncFormFields();
    }

    private function syncFormFields(): void
    {
        $this->editCompanyName = $this->customer->company_name;
        $this->editUserName    = $this->customer->user?->name ?? '';

        $addr = $this->customer->delivery_address ?? [];
        $this->addrStreet  = $addr['street']  ?? '';
        $this->addrCity    = $addr['city']    ?? '';
        $this->addrZip     = $addr['zip']     ?? '';
        $this->addrCountry = $addr['country'] ?? 'SK';
    }

    // ── Points ───────────────────────────────────────────────────────────────

    public function adjust(): void
    {
        $this->validate([
            'adjustAmount' => ['required', 'integer', 'not_in:0'],
            'adjustNote'   => ['required', 'string', 'max:500'],
        ]);

        app(PointsService::class)->manualAdjustment(
            $this->customer,
            $this->adjustAmount,
            $this->adjustNote,
            auth()->id(),
        );

        activity()->causedBy(auth()->user())->performedOn($this->customer)
            ->withProperties(['amount' => $this->adjustAmount, 'note' => $this->adjustNote])
            ->log('manual_adjustment');

        $this->adjustAmount = 0;
        $this->adjustNote   = '';
        $this->customer->refresh();
        session()->flash('success', 'Body boli upravené.');
    }

    // ── Profile ──────────────────────────────────────────────────────────────

    public function saveProfile(): void
    {
        $this->validate([
            'editCompanyName' => ['required', 'string', 'max:255'],
            'editUserName'    => ['nullable', 'string', 'max:255'],
        ]);

        $this->customer->update(['company_name' => $this->editCompanyName]);

        if ($this->customer->user && $this->editUserName !== '') {
            $this->customer->user->update(['name' => $this->editUserName]);
        }

        activity()->causedBy(auth()->user())->performedOn($this->customer)
            ->withProperties(['company_name' => $this->editCompanyName, 'user_name' => $this->editUserName])
            ->log('profile_updated');

        $this->customer->refresh();
        $this->editingProfile = false;
        session()->flash('success', 'Profil bol aktualizovaný.');
    }

    public function cancelProfile(): void
    {
        $this->editingProfile = false;
        $this->syncFormFields();
        $this->resetErrorBag(['editCompanyName', 'editUserName']);
    }

    // ── Address ──────────────────────────────────────────────────────────────

    public function saveAddress(): void
    {
        $this->validate([
            'addrStreet'  => ['required', 'string', 'max:255'],
            'addrCity'    => ['required', 'string', 'max:100'],
            'addrZip'     => ['required', 'string', 'max:20'],
            'addrCountry' => ['required', 'string', 'max:100'],
        ]);

        $this->customer->update([
            'delivery_address' => [
                'street'  => $this->addrStreet,
                'city'    => $this->addrCity,
                'zip'     => $this->addrZip,
                'country' => $this->addrCountry,
            ],
        ]);

        activity()->causedBy(auth()->user())->performedOn($this->customer)
            ->log('address_updated');

        $this->customer->refresh();
        $this->editingAddress = false;
        session()->flash('success', 'Adresa bola uložená.');
    }

    public function cancelAddress(): void
    {
        $this->editingAddress = false;
        $this->syncFormFields();
        $this->resetErrorBag(['addrStreet', 'addrCity', 'addrZip', 'addrCountry']);
    }

    // ── Password ─────────────────────────────────────────────────────────────

    public function savePassword(): void
    {
        $this->validate([
            'newPassword'             => ['required', 'string', 'min:8', 'confirmed'],
            'newPasswordConfirmation' => ['required'],
        ]);

        abort_unless($this->customer->user, 422, 'Zákazník nemá priradený účet.');

        $this->customer->user->update(['password' => Hash::make($this->newPassword)]);

        activity()->causedBy(auth()->user())->performedOn($this->customer)
            ->log('password_reset_by_admin');

        $this->newPassword             = '';
        $this->newPasswordConfirmation = '';
        $this->editingPassword         = false;
        session()->flash('success', 'Heslo bolo zmenené.');
    }

    public function cancelPassword(): void
    {
        $this->editingPassword         = false;
        $this->newPassword             = '';
        $this->newPasswordConfirmation = '';
        $this->resetErrorBag(['newPassword', 'newPasswordConfirmation']);
    }

    // ── Render ───────────────────────────────────────────────────────────────

    public function render()
    {
        $this->customer->load(['user', 'latestInvitation']);

        $recentCredits = $this->customer->pointsCredits()->latest('credited_at')->limit(10)->get();
        $recentOrders  = $this->customer->orders()->with('bonus')->latest()->limit(5)->get();

        return view('livewire.admin.customer-detail', [
            'customer'      => $this->customer,
            'recentCredits' => $recentCredits,
            'recentOrders'  => $recentOrders,
        ])->layout('layouts.admin', ['title' => $this->customer->company_name]);
    }
}
