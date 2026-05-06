<?php

declare(strict_types=1);

namespace App\Livewire\Customer;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

class Profile extends Component
{
    // Profile
    public string $companyName = '';
    public string $userName = '';

    // Address
    public string $addrStreet  = '';
    public string $addrCity    = '';
    public string $addrZip     = '';
    public string $addrCountry = '';

    // Password
    public string $currentPassword = '';
    public string $newPassword = '';
    public string $newPasswordConfirmation = '';

    public function mount(): void
    {
        $user     = auth()->user();
        $customer = $user->customer;

        $this->companyName = $customer->company_name;
        $this->userName    = $user->name ?? '';

        $addr = $customer->delivery_address ?? [];
        $this->addrStreet  = $addr['street']  ?? '';
        $this->addrCity    = $addr['city']    ?? '';
        $this->addrZip     = $addr['zip']     ?? '';
        $this->addrCountry = $addr['country'] ?? 'SK';
    }

    public function saveProfile(): void
    {
        $this->validate([
            'companyName' => ['required', 'string', 'max:255'],
            'userName'    => ['required', 'string', 'max:255'],
        ]);

        $user     = auth()->user();
        $customer = $user->customer;

        $customer->update(['company_name' => $this->companyName]);
        $user->update(['name' => $this->userName]);

        session()->flash('profile_success', 'Profil bol aktualizovaný.');
    }

    public function saveAddress(): void
    {
        $this->validate([
            'addrStreet'  => ['required', 'string', 'max:255'],
            'addrCity'    => ['required', 'string', 'max:100'],
            'addrZip'     => ['required', 'string', 'max:20'],
            'addrCountry' => ['required', 'string', 'max:100'],
        ]);

        auth()->user()->customer->update([
            'delivery_address' => [
                'street'  => $this->addrStreet,
                'city'    => $this->addrCity,
                'zip'     => $this->addrZip,
                'country' => $this->addrCountry,
            ],
        ]);

        session()->flash('address_success', 'Adresa bola uložená.');
    }

    public function savePassword(): void
    {
        $this->validate([
            'currentPassword' => ['required', 'string'],
            'newPassword'     => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = auth()->user();

        if (! Hash::check($this->currentPassword, $user->password)) {
            $this->addError('currentPassword', 'Aktuálne heslo nie je správne.');
            return;
        }

        $user->update(['password' => Hash::make($this->newPassword)]);

        $this->currentPassword         = '';
        $this->newPassword             = '';
        $this->newPasswordConfirmation = '';

        session()->flash('password_success', 'Heslo bolo zmenené.');
    }

    public function render()
    {
        return view('livewire.customer.profile')
            ->layout('layouts.customer', ['title' => 'Môj profil']);
    }
}
