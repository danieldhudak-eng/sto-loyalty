<div>
<style>
    .cd-section { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); overflow: hidden; }
    .cd-section-head { display: flex; align-items: center; justify-content: space-between; padding: .875rem 1.25rem; border-bottom: 1px solid var(--color-line); }
    .cd-section-title { font-size: 1rem; font-weight: 700; color: var(--color-ink); margin: 0; }
    .cd-edit-btn { padding: .35rem .75rem; background: transparent; border: 1px solid var(--color-line); border-radius: var(--radius); font-size: .8125rem; font-weight: 600; color: var(--color-ink-muted); cursor: pointer; font-family: inherit; transition: all .15s; }
    .cd-edit-btn:hover { border-color: var(--color-ink); color: var(--color-ink); }
    .cd-body { padding: 1.25rem; }
    .cd-dl { display: grid; grid-template-columns: max-content 1fr; gap: .5rem 1.5rem; font-size: .875rem; }
    .cd-dl dt { color: var(--color-ink-muted); font-weight: 500; }
    .cd-dl dd { margin: 0; color: var(--color-ink); }
    .cd-form { display: flex; flex-direction: column; gap: .75rem; }
    .cd-form-row { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; }
    .cd-label { display: block; font-size: .8125rem; font-weight: 500; color: var(--color-ink-muted); margin-bottom: .25rem; }
    .cd-input { width: 100%; box-sizing: border-box; padding: .5rem .75rem; border: 1px solid var(--color-line); border-radius: var(--radius); font-size: .875rem; color: var(--color-ink); background: var(--color-paper); font-family: inherit; }
    .cd-input:focus { outline: none; border-color: var(--color-ink); }
    .cd-input-error { border-color: var(--color-alert) !important; }
    .cd-error { font-size: .75rem; color: var(--color-alert); margin: .2rem 0 0; }
    .cd-form-actions { display: flex; gap: .5rem; margin-top: .25rem; }
    .cd-save-btn { padding: .5rem 1rem; background: var(--color-brand); color: var(--color-brand-mustard); border: none; border-radius: var(--radius); font-size: .875rem; font-weight: 600; cursor: pointer; font-family: inherit; transition: background .15s; }
    .cd-save-btn:hover { background: var(--color-brand-dark); }
    .cd-cancel-btn { padding: .5rem .875rem; background: transparent; border: 1px solid var(--color-line); border-radius: var(--radius); font-size: .875rem; font-weight: 500; color: var(--color-ink-muted); cursor: pointer; font-family: inherit; }
    .cd-cancel-btn:hover { border-color: var(--color-ink-muted); color: var(--color-ink); }
    .cd-empty-addr { padding: .75rem; background: var(--color-soft); border-radius: var(--radius); font-size: .875rem; color: var(--color-ink-muted); text-align: center; }
    .cd-password-hint { font-size: .75rem; color: var(--color-ink-muted); margin-top: .25rem; }
</style>

{{-- Breadcrumb --}}
<nav style="font-size:.8125rem; color:var(--color-ink-muted); margin-bottom:1rem;">
    <a href="{{ route('admin.customers.index') }}" style="color:var(--color-ink-muted); text-decoration:none;">Zákazníci</a>
    <span style="margin:0 .375rem;">›</span>
    <span style="color:var(--color-ink);">{{ $customer->company_name }}</span>
</nav>

{{-- Page head --}}
<div style="display:flex; align-items:center; gap:.75rem; flex-wrap:wrap; margin-bottom:1.5rem;">
    <h1 style="font-size:1.5rem; font-weight:700; color:var(--color-ink); margin:0; flex:1;">{{ $customer->company_name }}</h1>

    @if($customer->status === 'active')
        <span style="display:inline-block; padding:.25rem .625rem; border-radius:var(--radius); font-size:.8125rem; font-weight:600; background:var(--color-success-bg); color:var(--color-success);">Aktívny</span>
    @elseif($customer->status === 'pending_invite')
        <span style="display:inline-block; padding:.25rem .625rem; border-radius:var(--radius); font-size:.8125rem; font-weight:600; background:var(--color-warn-bg); color:var(--color-warn-ink);">Čaká na pozvánku</span>
    @else
        <span style="display:inline-block; padding:.25rem .625rem; border-radius:var(--radius); font-size:.8125rem; font-weight:600; background:var(--color-soft); color:var(--color-ink-muted);">{{ $customer->status }}</span>
    @endif

    @if($customer->status === 'pending_invite' || !$customer->user)
        <form method="POST" action="{{ route('admin.customers.invite', $customer) }}" style="margin:0;">
            @csrf
            <button type="submit" style="padding:.5rem 1rem; background:var(--color-brand); color:var(--color-brand-mustard); border:none; border-radius:var(--radius); font-size:.875rem; font-weight:600; cursor:pointer; white-space:nowrap;">
                Pozvať
            </button>
        </form>
    @endif
</div>

{{-- Flash --}}
@if(session('success'))
    <div style="padding:.75rem 1rem; background:var(--color-success-bg); color:var(--color-success); border-radius:var(--radius); margin-bottom:1.25rem; font-size:.875rem; font-weight:500;">
        ✓ {{ session('success') }}
    </div>
@endif

{{-- Two-column layout --}}
<div style="display:grid; grid-template-columns:1fr 340px; gap:1.25rem; align-items:start;">

    {{-- ═══ LEFT ═══ --}}
    <div style="display:flex; flex-direction:column; gap:1.25rem;">

        {{-- ── Profile card ── --}}
        <div class="cd-section">
            <div class="cd-section-head">
                <h2 class="cd-section-title">Profil zákazníka</h2>
                @if(!$editingProfile)
                    <button wire:click="$set('editingProfile', true)" class="cd-edit-btn">Upraviť</button>
                @endif
            </div>
            <div class="cd-body">
                @if(!$editingProfile)
                    <dl class="cd-dl">
                        <dt>SAP ID</dt>
                        <dd style="font-family:monospace;">{{ $customer->sap_id }}</dd>

                        <dt>Firma</dt>
                        <dd>{{ $customer->company_name }}</dd>

                        <dt>Meno kontaktu</dt>
                        <dd>{{ $customer->user?->name ?? '—' }}</dd>

                        <dt>E-mail</dt>
                        <dd>{{ $customer->user?->email ?? '—' }}</dd>

                        <dt>Mena</dt>
                        <dd>{{ $customer->currency ?? '—' }}</dd>

                        <dt>Org.</dt>
                        <dd>{{ $customer->sales_org ?? '—' }}</dd>

                        <dt>Vytvorený</dt>
                        <dd>{{ $customer->created_at->format('d.m.Y H:i') }}</dd>
                    </dl>
                @else
                    <div class="cd-form">
                        <div>
                            <label class="cd-label">Názov firmy *</label>
                            <input
                                wire:model="editCompanyName"
                                type="text"
                                class="cd-input @error('editCompanyName') cd-input-error @enderror"
                                placeholder="Názov spoločnosti"
                            >
                            @error('editCompanyName') <p class="cd-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="cd-label">Meno kontaktnej osoby</label>
                            <input
                                wire:model="editUserName"
                                type="text"
                                class="cd-input @error('editUserName') cd-input-error @enderror"
                                placeholder="Meno a priezvisko"
                                {{ !$customer->user ? 'disabled' : '' }}
                            >
                            @if(!$customer->user)
                                <p class="cd-password-hint">Zákazník ešte nemá aktivovaný účet.</p>
                            @endif
                            @error('editUserName') <p class="cd-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="cd-form-actions">
                            <button wire:click="saveProfile" wire:loading.attr="disabled" class="cd-save-btn">
                                <span wire:loading.remove wire:target="saveProfile">Uložiť</span>
                                <span wire:loading wire:target="saveProfile">Ukladám…</span>
                            </button>
                            <button wire:click="cancelProfile" class="cd-cancel-btn">Zrušiť</button>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- ── Delivery address card ── --}}
        <div class="cd-section">
            <div class="cd-section-head">
                <h2 class="cd-section-title">Adresa doručenia</h2>
                @if(!$editingAddress)
                    <button wire:click="$set('editingAddress', true)" class="cd-edit-btn">
                        {{ $customer->delivery_address ? 'Upraviť' : 'Pridať' }}
                    </button>
                @endif
            </div>
            <div class="cd-body">
                @if(!$editingAddress)
                    @if($customer->delivery_address)
                        <dl class="cd-dl">
                            <dt>Ulica</dt>
                            <dd>{{ $customer->delivery_address['street'] ?? '—' }}</dd>
                            <dt>Mesto</dt>
                            <dd>{{ $customer->delivery_address['city'] ?? '—' }}</dd>
                            <dt>PSČ</dt>
                            <dd>{{ $customer->delivery_address['zip'] ?? '—' }}</dd>
                            <dt>Krajina</dt>
                            <dd>{{ $customer->delivery_address['country'] ?? '—' }}</dd>
                        </dl>
                    @else
                        <div class="cd-empty-addr">Adresa doručenia nie je nastavená.</div>
                    @endif
                @else
                    <div class="cd-form">
                        <div>
                            <label class="cd-label">Ulica a číslo *</label>
                            <input
                                wire:model="addrStreet"
                                type="text"
                                class="cd-input @error('addrStreet') cd-input-error @enderror"
                                placeholder="napr. Hlavná 12"
                            >
                            @error('addrStreet') <p class="cd-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="cd-form-row">
                            <div>
                                <label class="cd-label">Mesto *</label>
                                <input
                                    wire:model="addrCity"
                                    type="text"
                                    class="cd-input @error('addrCity') cd-input-error @enderror"
                                    placeholder="napr. Bratislava"
                                >
                                @error('addrCity') <p class="cd-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="cd-label">PSČ *</label>
                                <input
                                    wire:model="addrZip"
                                    type="text"
                                    class="cd-input @error('addrZip') cd-input-error @enderror"
                                    placeholder="napr. 811 01"
                                >
                                @error('addrZip') <p class="cd-error">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <div>
                            <label class="cd-label">Krajina *</label>
                            <input
                                wire:model="addrCountry"
                                type="text"
                                class="cd-input @error('addrCountry') cd-input-error @enderror"
                                placeholder="napr. Slovensko"
                            >
                            @error('addrCountry') <p class="cd-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="cd-form-actions">
                            <button wire:click="saveAddress" wire:loading.attr="disabled" class="cd-save-btn">
                                <span wire:loading.remove wire:target="saveAddress">Uložiť adresu</span>
                                <span wire:loading wire:target="saveAddress">Ukladám…</span>
                            </button>
                            <button wire:click="cancelAddress" class="cd-cancel-btn">Zrušiť</button>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- ── Recent orders ── --}}
        <div class="cd-section">
            <div class="cd-section-head">
                <h2 class="cd-section-title">Posledné objednávky</h2>
                <a href="{{ route('admin.orders.index') }}?customer={{ $customer->id }}" style="font-size:.8125rem; color:var(--color-ink-muted); text-decoration:none;">Všetky →</a>
            </div>
            <table style="width:100%; border-collapse:collapse; font-size:.875rem;">
                <thead>
                    <tr style="background:var(--color-soft);">
                        <th style="padding:.5rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted);">Bonus</th>
                        <th style="padding:.5rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted);">Stav</th>
                        <th style="padding:.5rem 1rem; text-align:right; font-weight:600; color:var(--color-ink-muted);">Body</th>
                        <th style="padding:.5rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted); white-space:nowrap;">Dátum</th>
                        <th style="padding:.5rem 1rem;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr style="border-top:1px solid var(--color-line);">
                            <td style="padding:.625rem 1rem; color:var(--color-ink);">{{ $order->bonus?->name ?? '—' }}</td>
                            <td style="padding:.625rem 1rem;">
                                <span class="a-badge a-badge-{{ $order->status }}">{{ __('orders.status.' . $order->status) }}</span>
                            </td>
                            <td style="padding:.625rem 1rem; text-align:right; font-family:monospace; color:var(--color-ink);">{{ number_format($order->pointsSpend?->amount ?? 0) }}</td>
                            <td style="padding:.625rem 1rem; color:var(--color-ink-muted); white-space:nowrap;">{{ $order->created_at->format('d.m.Y') }}</td>
                            <td style="padding:.625rem 1rem; text-align:right;">
                                <a href="{{ route('admin.orders.show', $order) }}" style="font-size:.8125rem; font-weight:600; color:var(--color-brand-mustard); text-decoration:none;">Detail →</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding:1.5rem 1rem; text-align:center; color:var(--color-ink-muted);">Žiadne objednávky.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- ═══ RIGHT ═══ --}}
    <div style="display:flex; flex-direction:column; gap:1.25rem;">

        {{-- Balance --}}
        <div style="background:var(--color-brand-tint); border:1px solid var(--color-brand); border-radius:var(--radius-lg); padding:1.5rem; text-align:center;">
            <div style="font-size:2.5rem; font-weight:800; color:var(--color-ink); line-height:1; letter-spacing:-.025em;">
                {{ number_format($customer->balance()) }}
            </div>
            <div style="font-size:.875rem; font-weight:600; color:var(--color-brand-mustard); margin-top:.375rem;">bodov</div>
        </div>

        {{-- ── Manual points adjustment ── --}}
        <div class="cd-section">
            <div class="cd-section-head">
                <h2 class="cd-section-title">Manuálna úprava bodov</h2>
            </div>
            <div class="cd-body">
                <div class="cd-form">
                    <div>
                        <label class="cd-label">Body <span style="font-weight:400;">(záporné = odpočet)</span></label>
                        <input
                            wire:model="adjustAmount"
                            type="number"
                            class="cd-input @error('adjustAmount') cd-input-error @enderror"
                            placeholder="napr. 100 alebo -50"
                        >
                        @error('adjustAmount') <p class="cd-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="cd-label">Poznámka *</label>
                        <input
                            wire:model="adjustNote"
                            type="text"
                            class="cd-input @error('adjustNote') cd-input-error @enderror"
                            placeholder="Dôvod úpravy…"
                            maxlength="500"
                        >
                        @error('adjustNote') <p class="cd-error">{{ $message }}</p> @enderror
                    </div>
                    <button wire:click="adjust" wire:loading.attr="disabled" class="cd-save-btn" style="width:100%;">
                        <span wire:loading.remove wire:target="adjust">Uložiť úpravu</span>
                        <span wire:loading wire:target="adjust">Ukladám…</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- ── Password reset ── --}}
        <div class="cd-section">
            <div class="cd-section-head">
                <h2 class="cd-section-title">Heslo</h2>
                @if(!$editingPassword && $customer->user)
                    <button wire:click="$set('editingPassword', true)" class="cd-edit-btn">Zmeniť</button>
                @endif
            </div>
            <div class="cd-body">
                @if(!$customer->user)
                    <div class="cd-empty-addr">Zákazník ešte nemá aktivovaný účet.</div>
                @elseif(!$editingPassword)
                    <p style="font-size:.875rem; color:var(--color-ink-muted); margin:0;">
                        Heslo zákazníka môže byť zmenené administrátorom. Zákazník sa musí potom prihlásiť novým heslom.
                    </p>
                @else
                    <div class="cd-form">
                        <div>
                            <label class="cd-label">Nové heslo *</label>
                            <input
                                wire:model="newPassword"
                                type="password"
                                class="cd-input @error('newPassword') cd-input-error @enderror"
                                placeholder="Min. 8 znakov"
                                autocomplete="new-password"
                            >
                            @error('newPassword') <p class="cd-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="cd-label">Potvrdiť heslo *</label>
                            <input
                                wire:model="newPasswordConfirmation"
                                type="password"
                                class="cd-input @error('newPasswordConfirmation') cd-input-error @enderror"
                                placeholder="Zopakujte heslo"
                                autocomplete="new-password"
                            >
                        </div>
                        <p class="cd-password-hint">
                            Po zmene hesla bude zákazník musieť použiť nové heslo pri ďalšom prihlásení.
                        </p>
                        <div class="cd-form-actions">
                            <button wire:click="savePassword" wire:loading.attr="disabled" class="cd-save-btn">
                                <span wire:loading.remove wire:target="savePassword">Uložiť heslo</span>
                                <span wire:loading wire:target="savePassword">Ukladám…</span>
                            </button>
                            <button wire:click="cancelPassword" class="cd-cancel-btn">Zrušiť</button>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- ── Recent credits ── --}}
        <div class="cd-section">
            <div class="cd-section-head">
                <h2 class="cd-section-title">Posledné prírastky bodov</h2>
            </div>
            <ul style="list-style:none; margin:0; padding:0;">
                @forelse($recentCredits as $credit)
                    <li style="display:flex; justify-content:space-between; align-items:center; padding:.625rem 1.25rem; border-top:1px solid var(--color-line); font-size:.8125rem;">
                        <div>
                            <div style="color:var(--color-ink);">{{ $credit->credited_at?->format('d.m.Y') ?? '—' }}</div>
                            <div style="color:var(--color-ink-muted); font-size:.75rem;">{{ $credit->source ?? '' }}</div>
                        </div>
                        <span style="font-weight:700; color:var(--color-success); font-family:monospace;">+{{ number_format($credit->amount_initial) }}</span>
                    </li>
                @empty
                    <li style="padding:1.25rem; text-align:center; color:var(--color-ink-muted); font-size:.875rem;">Žiadne záznamy.</li>
                @endforelse
            </ul>
        </div>

    </div>
</div>
</div>
