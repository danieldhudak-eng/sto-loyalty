<div>
<style>
    .pr-page { max-width: 800px; margin: 0 auto; padding: 32px; }
    .pr-title { font-size: 28px; font-weight: 800; letter-spacing: -0.025em; margin-bottom: 4px; }
    .pr-lede  { font-size: 14px; color: var(--color-ink-muted); margin-bottom: 32px; }
    .pr-card  { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); margin-bottom: 20px; overflow: hidden; }
    .pr-card-head { padding: 16px 24px; border-bottom: 1px solid var(--color-line); display: flex; align-items: center; gap: 12px; }
    .pr-card-icon { width: 36px; height: 36px; border-radius: 10px; background: var(--color-soft); display: grid; place-items: center; flex-shrink: 0; color: var(--color-ink); }
    .pr-card-title { font-size: 15px; font-weight: 700; }
    .pr-card-body { padding: 24px; display: flex; flex-direction: column; gap: 16px; }
    .pr-field { display: flex; flex-direction: column; gap: 6px; }
    .pr-label { font-size: 13px; font-weight: 600; color: var(--color-ink-muted); }
    .pr-input { padding: 10px 14px; border: 1px solid var(--color-line); border-radius: var(--radius); font-size: 14px; color: var(--color-ink); font-family: inherit; background: var(--color-paper); transition: border-color .15s; }
    .pr-input:focus { outline: none; border-color: var(--color-ink); }
    .pr-input.error { border-color: var(--color-alert); }
    .pr-error { font-size: 12px; color: var(--color-alert); }
    .pr-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    @media (max-width: 600px) { .pr-row { grid-template-columns: 1fr; } .pr-page { padding: 20px 16px; } }
    .pr-actions { display: flex; align-items: center; gap: 10px; padding-top: 4px; }
    .pr-btn { padding: 10px 22px; background: var(--color-brand); color: var(--color-ink); border: none; border-radius: var(--radius); font-weight: 700; font-size: 14px; cursor: pointer; font-family: inherit; transition: background .15s; }
    .pr-btn:hover { background: var(--color-brand-dark); }
    .pr-btn:disabled { background: var(--color-soft); color: var(--color-ink-muted); cursor: not-allowed; }
    .pr-flash { display: flex; align-items: center; gap: 8px; padding: 10px 14px; border-radius: var(--radius); font-size: 13px; font-weight: 500; }
    .pr-flash.success { background: var(--color-success-bg); color: var(--color-success); }
    .pr-hint { font-size: 12px; color: var(--color-ink-muted); line-height: 1.4; }
</style>

<div class="pr-page">
    <h1 class="pr-title">Môj profil</h1>
    <p class="pr-lede">Spravujte svoje kontaktné údaje, adresu doručenia a heslo.</p>

    {{-- ── Profile card ── --}}
    <div class="pr-card">
        <div class="pr-card-head">
            <div class="pr-card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="pr-card-title">Kontaktné údaje</div>
        </div>
        <div class="pr-card-body">
            @if(session('profile_success'))
                <div class="pr-flash success">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    {{ session('profile_success') }}
                </div>
            @endif

            <div class="pr-row">
                <div class="pr-field">
                    <label class="pr-label">Názov firmy</label>
                    <input
                        wire:model="companyName"
                        type="text"
                        class="pr-input @error('companyName') error @enderror"
                        placeholder="Názov spoločnosti"
                    >
                    @error('companyName') <span class="pr-error">{{ $message }}</span> @enderror
                </div>
                <div class="pr-field">
                    <label class="pr-label">Vaše meno</label>
                    <input
                        wire:model="userName"
                        type="text"
                        class="pr-input @error('userName') error @enderror"
                        placeholder="Meno a priezvisko"
                    >
                    @error('userName') <span class="pr-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="pr-field">
                <label class="pr-label">E-mail</label>
                <input
                    type="email"
                    value="{{ auth()->user()->email }}"
                    class="pr-input"
                    disabled
                    style="opacity:.6; cursor:not-allowed;"
                >
                <span class="pr-hint">E-mail je priradený administrátorom a nedá sa zmeniť tu.</span>
            </div>

            <div class="pr-actions">
                <button wire:click="saveProfile" wire:loading.attr="disabled" class="pr-btn">
                    <span wire:loading.remove wire:target="saveProfile">Uložiť zmeny</span>
                    <span wire:loading wire:target="saveProfile">Ukladám…</span>
                </button>
            </div>
        </div>
    </div>

    {{-- ── Address card ── --}}
    <div class="pr-card">
        <div class="pr-card-head">
            <div class="pr-card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            </div>
            <div class="pr-card-title">Adresa doručenia</div>
        </div>
        <div class="pr-card-body">
            @if(session('address_success'))
                <div class="pr-flash success">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    {{ session('address_success') }}
                </div>
            @endif

            <div class="pr-field">
                <label class="pr-label">Ulica a číslo</label>
                <input
                    wire:model="addrStreet"
                    type="text"
                    class="pr-input @error('addrStreet') error @enderror"
                    placeholder="napr. Hlavná 12"
                >
                @error('addrStreet') <span class="pr-error">{{ $message }}</span> @enderror
            </div>

            <div class="pr-row">
                <div class="pr-field">
                    <label class="pr-label">Mesto</label>
                    <input
                        wire:model="addrCity"
                        type="text"
                        class="pr-input @error('addrCity') error @enderror"
                        placeholder="napr. Bratislava"
                    >
                    @error('addrCity') <span class="pr-error">{{ $message }}</span> @enderror
                </div>
                <div class="pr-field">
                    <label class="pr-label">PSČ</label>
                    <input
                        wire:model="addrZip"
                        type="text"
                        class="pr-input @error('addrZip') error @enderror"
                        placeholder="napr. 811 01"
                    >
                    @error('addrZip') <span class="pr-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="pr-field">
                <label class="pr-label">Krajina</label>
                <input
                    wire:model="addrCountry"
                    type="text"
                    class="pr-input @error('addrCountry') error @enderror"
                    placeholder="napr. Slovensko"
                >
                @error('addrCountry') <span class="pr-error">{{ $message }}</span> @enderror
            </div>

            <p class="pr-hint">Táto adresa bude predvyplnená pri fyzických objednávkach.</p>

            <div class="pr-actions">
                <button wire:click="saveAddress" wire:loading.attr="disabled" class="pr-btn">
                    <span wire:loading.remove wire:target="saveAddress">Uložiť adresu</span>
                    <span wire:loading wire:target="saveAddress">Ukladám…</span>
                </button>
            </div>
        </div>
    </div>

    {{-- ── Password card ── --}}
    <div class="pr-card">
        <div class="pr-card-head">
            <div class="pr-card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </div>
            <div class="pr-card-title">Zmena hesla</div>
        </div>
        <div class="pr-card-body">
            @if(session('password_success'))
                <div class="pr-flash success">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    {{ session('password_success') }}
                </div>
            @endif

            <div class="pr-field">
                <label class="pr-label">Aktuálne heslo</label>
                <input
                    wire:model="currentPassword"
                    type="password"
                    class="pr-input @error('currentPassword') error @enderror"
                    placeholder="Vaše súčasné heslo"
                    autocomplete="current-password"
                >
                @error('currentPassword') <span class="pr-error">{{ $message }}</span> @enderror
            </div>

            <div class="pr-row">
                <div class="pr-field">
                    <label class="pr-label">Nové heslo</label>
                    <input
                        wire:model="newPassword"
                        type="password"
                        class="pr-input @error('newPassword') error @enderror"
                        placeholder="Min. 8 znakov"
                        autocomplete="new-password"
                    >
                    @error('newPassword') <span class="pr-error">{{ $message }}</span> @enderror
                </div>
                <div class="pr-field">
                    <label class="pr-label">Potvrdiť nové heslo</label>
                    <input
                        wire:model="newPasswordConfirmation"
                        type="password"
                        class="pr-input"
                        placeholder="Zopakujte heslo"
                        autocomplete="new-password"
                    >
                </div>
            </div>

            <div class="pr-actions">
                <button wire:click="savePassword" wire:loading.attr="disabled" class="pr-btn">
                    <span wire:loading.remove wire:target="savePassword">Zmeniť heslo</span>
                    <span wire:loading wire:target="savePassword">Meníme…</span>
                </button>
            </div>
        </div>
    </div>
</div>
</div>
