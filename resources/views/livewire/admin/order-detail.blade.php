<style>
.od-page { font-family: var(--font-body); color: var(--color-ink); }

/* Breadcrumb */
.od-breadcrumb { display: flex; align-items: center; gap: .4rem; font-size: .85rem; color: var(--color-ink-muted); margin-bottom: 1.25rem; }
.od-breadcrumb a { color: var(--color-ink-muted); text-decoration: none; }
.od-breadcrumb a:hover { color: var(--color-brand); }
.od-breadcrumb-sep { color: var(--color-line); }

/* Page head */
.od-head { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: .75rem; margin-bottom: 1.75rem; }
.od-head-left { display: flex; align-items: center; gap: .75rem; }
.od-title { font-size: 1.4rem; font-weight: 700; color: var(--color-ink); margin: 0; }
.od-back { color: var(--color-ink-muted); text-decoration: none; font-size: .875rem; }
.od-back:hover { color: var(--color-brand); }

/* Status badge */
.badge { display: inline-block; padding: .25rem .65rem; border-radius: 99px; font-size: .8rem; font-weight: 700; white-space: nowrap; }
.badge--orange  { background: var(--color-warn-bg);    color: var(--color-warn-ink); }
.badge--green   { background: var(--color-success-bg); color: var(--color-success); }
.badge--red     { background: var(--color-alert-bg);   color: var(--color-alert); }
.badge--blue    { background: var(--color-info-bg);    color: var(--color-info-ink); }

/* Flash */
.od-flash { padding: .85rem 1rem; border-radius: var(--radius); margin-bottom: 1.25rem; font-size: .9rem; }
.od-flash--success { background: var(--color-success-bg); color: var(--color-success); border: 1px solid var(--color-success); }
.od-flash--error   { background: var(--color-alert-bg);   color: var(--color-alert);   border: 1px solid var(--color-alert); }

/* Two-column layout */
.od-layout { display: grid; grid-template-columns: 1fr 340px; gap: 1.5rem; align-items: start; }
@media (max-width: 900px) { .od-layout { grid-template-columns: 1fr; } }

/* Cards */
.od-card { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); overflow: hidden; margin-bottom: 1.25rem; }
.od-card-head { padding: .75rem 1.25rem; border-bottom: 1px solid var(--color-line); background: var(--color-soft); }
.od-card-title { font-size: .8rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: var(--color-ink-muted); margin: 0; }
.od-card-body { padding: 1.1rem 1.25rem; }

/* DL grid */
.od-dl { display: grid; grid-template-columns: 140px 1fr; gap: .45rem .75rem; font-size: .875rem; }
.od-dt { color: var(--color-ink-muted); font-weight: 500; }
.od-dd { color: var(--color-ink); font-weight: 400; margin: 0; }
.od-dd strong { font-weight: 600; }

/* Bonus thumb */
.od-bonus-row { display: flex; gap: 1rem; align-items: flex-start; }
.od-bonus-thumb { width: 72px; height: 72px; border-radius: var(--radius); background: var(--color-soft); border: 1px solid var(--color-line); display: flex; align-items: center; justify-content: center; color: var(--color-ink-muted); font-size: .7rem; flex-shrink: 0; overflow: hidden; }
.od-bonus-thumb img { width: 100%; height: 100%; object-fit: cover; }
.od-bonus-info { flex: 1; }
.od-bonus-name { font-size: 1rem; font-weight: 700; margin: 0 0 .5rem; }

/* Refund info */
.od-refund-callout { background: var(--color-info-bg); border-radius: var(--radius); padding: .75rem 1rem; font-size: .875rem; color: var(--color-info-ink); margin-top: .75rem; }

/* Right panel — sticky */
.od-panel { position: sticky; top: 1.5rem; background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); overflow: hidden; }
.od-panel-head { padding: .75rem 1.25rem; border-bottom: 1px solid var(--color-line); background: var(--color-soft); display: flex; align-items: center; justify-content: space-between; }
.od-panel-label { font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: var(--color-ink-muted); }
.od-panel-body { padding: 1.1rem 1.25rem; }

.od-form-group { margin-bottom: 1rem; }
.od-form-label { display: block; font-size: .8rem; font-weight: 600; color: var(--color-ink-muted); margin-bottom: .35rem; }
.od-form-select, .od-form-textarea {
    width: 100%; box-sizing: border-box;
    border: 1px solid var(--color-line); border-radius: var(--radius);
    background: var(--color-paper); color: var(--color-ink);
    padding: .5rem .75rem; font-size: .875rem; font-family: var(--font-body);
    outline: none; transition: border-color .15s;
}
.od-form-select:focus, .od-form-textarea:focus { border-color: var(--color-brand); }
.od-form-textarea { resize: vertical; min-height: 80px; }
.od-form-error { font-size: .78rem; color: var(--color-alert); margin-top: .3rem; }

.od-btn-submit {
    width: 100%; padding: .65rem 1rem;
    background: var(--color-brand); color: #fff;
    border: none; border-radius: var(--radius);
    font-size: .9rem; font-weight: 700; cursor: pointer;
    transition: opacity .15s;
}
.od-btn-submit:hover { opacity: .88; }
.od-btn-submit:disabled { opacity: .45; cursor: not-allowed; }

.od-status-display { padding: .75rem 0; margin-bottom: .75rem; border-bottom: 1px solid var(--color-line); }
.od-status-display-label { font-size: .75rem; text-transform: uppercase; letter-spacing: .04em; color: var(--color-ink-muted); margin-bottom: .35rem; }

.od-no-transitions { font-size: .85rem; color: var(--color-ink-muted); text-align: center; padding: .75rem 0; }
</style>

<div class="od-page">

    {{-- Flash messages --}}
    @if (session()->has('success'))
        <div class="od-flash od-flash--success">&#10003; {{ session('success') }}</div>
    @endif
    @if ($errors->has('newStatus'))
        <div class="od-flash od-flash--error">{{ $errors->first('newStatus') }}</div>
    @endif

    {{-- Breadcrumb --}}
    <nav class="od-breadcrumb">
        <a href="{{ route('admin.orders.index') }}">Objednávky</a>
        <span class="od-breadcrumb-sep">›</span>
        <span>#{{ $order->id }}</span>
    </nav>

    {{-- Page head --}}
    <div class="od-head">
        <div class="od-head-left">
            <h1 class="od-title">Objednávka #{{ $order->id }}</h1>
            @php
                $statusBadge = match($order->status) {
                    'pending'    => ['badge--orange', 'Čaká'],
                    'accepted'   => ['badge--green',  'Schválená'],
                    'declined'   => ['badge--red',    'Zamietnutá'],
                    'on_hold'    => ['badge--blue',   'Pozastavená'],
                    'delivered'  => ['badge--green',  'Doručená'],
                    'downloaded' => ['badge--blue',   'Stiahnutá'],
                    default      => ['badge--blue',    $order->status],
                };
            @endphp
            <span class="badge {{ $statusBadge[0] }}">{{ $statusBadge[1] }}</span>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="od-back">← Späť na objednávky</a>
    </div>

    {{-- Two-column layout --}}
    <div class="od-layout">

        {{-- LEFT: order details --}}
        <div class="od-left">

            {{-- Customer card --}}
            <div class="od-card">
                <div class="od-card-head"><h2 class="od-card-title">Zákazník</h2></div>
                <div class="od-card-body">
                    <dl class="od-dl">
                        <dt class="od-dt">Firma</dt>
                        <dd class="od-dd"><strong>{{ $order->customer?->company_name ?? '—' }}</strong></dd>

                        <dt class="od-dt">SAP ID</dt>
                        <dd class="od-dd">{{ $order->customer?->sap_id ?? '—' }}</dd>

                        <dt class="od-dt">E-mail</dt>
                        <dd class="od-dd">
                            @if ($order->customer?->email)
                                <a href="mailto:{{ $order->customer->email }}" style="color:var(--color-brand);">{{ $order->customer->email }}</a>
                            @else
                                —
                            @endif
                        </dd>

                        @if ($order->customer?->phone)
                            <dt class="od-dt">Telefón</dt>
                            <dd class="od-dd">{{ $order->customer->phone }}</dd>
                        @endif
                    </dl>
                </div>
            </div>

            {{-- Bonus card --}}
            <div class="od-card">
                <div class="od-card-head"><h2 class="od-card-title">Bonus</h2></div>
                <div class="od-card-body">
                    <div class="od-bonus-row">
                        <div class="od-bonus-thumb">
                            @if ($order->bonus?->getFirstMediaUrl('thumbnail'))
                                <img src="{{ $order->bonus->getFirstMediaUrl('thumbnail') }}" alt="">
                            @else
                                <span>Bez foto</span>
                            @endif
                        </div>
                        <div class="od-bonus-info">
                            <p class="od-bonus-name">{{ $order->bonus?->name ?? '—' }}</p>
                            <dl class="od-dl">
                                @if ($order->bonus?->category)
                                    <dt class="od-dt">Kategória</dt>
                                    <dd class="od-dd">{{ $order->bonus->category }}</dd>
                                @endif
                                @if ($order->bonus?->type)
                                    <dt class="od-dt">Typ</dt>
                                    <dd class="od-dd">{{ $order->bonus->type }}</dd>
                                @endif
                                @if ($order->variant ?? $order->bonus_variant)
                                    <dt class="od-dt">Variant</dt>
                                    <dd class="od-dd">{{ $order->variant ?? $order->bonus_variant }}</dd>
                                @endif
                                <dt class="od-dt">Množstvo</dt>
                                <dd class="od-dd">{{ $order->quantity ?? 1 }} ks</dd>

                                <dt class="od-dt">Bodov</dt>
                                <dd class="od-dd"><strong>{{ number_format($order->pointsSpend?->amount ?? $order->points_amount ?? 0) }} b.</strong></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Order metadata --}}
            <div class="od-card">
                <div class="od-card-head"><h2 class="od-card-title">Detail objednávky</h2></div>
                <div class="od-card-body">
                    <dl class="od-dl">
                        <dt class="od-dt">Vytvorená</dt>
                        <dd class="od-dd">{{ $order->created_at->format('d.m.Y H:i') }}</dd>

                        @if ($order->accepted_at)
                            <dt class="od-dt">Schválená</dt>
                            <dd class="od-dd">{{ \Carbon\Carbon::parse($order->accepted_at)->format('d.m.Y H:i') }}</dd>
                        @endif
                        @if ($order->delivered_at)
                            <dt class="od-dt">Doručená</dt>
                            <dd class="od-dd">{{ \Carbon\Carbon::parse($order->delivered_at)->format('d.m.Y H:i') }}</dd>
                        @endif
                        @if ($order->declined_at)
                            <dt class="od-dt">Zamietnutá</dt>
                            <dd class="od-dd">{{ \Carbon\Carbon::parse($order->declined_at)->format('d.m.Y H:i') }}</dd>
                        @endif
                        @if ($order->declined_reason)
                            <dt class="od-dt">Dôvod</dt>
                            <dd class="od-dd">{{ $order->declined_reason }}</dd>
                        @endif
                        @if ($order->admin_note)
                            <dt class="od-dt">Poznámka</dt>
                            <dd class="od-dd">{{ $order->admin_note }}</dd>
                        @endif
                    </dl>

                    {{-- Refund info --}}
                    @if ($order->status === 'declined' && $order->refundCredit)
                        <div class="od-refund-callout">
                            &#8635; Body boli vrátené zákazníkovi:
                            <strong>{{ number_format($order->refundCredit->amount) }} b.</strong>
                            ({{ \Carbon\Carbon::parse($order->refundCredit->created_at)->format('d.m.Y') }})
                        </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- RIGHT: status action panel --}}
        <div class="od-right">
            <div class="od-panel">
                <div class="od-panel-head">
                    <span class="od-panel-label">Zmena stavu</span>
                </div>
                <div class="od-panel-body">

                    {{-- Current status --}}
                    <div class="od-status-display">
                        <div class="od-status-display-label">Aktuálny stav</div>
                        <span class="badge {{ $statusBadge[0] }}">{{ $statusBadge[1] }}</span>
                    </div>

                    @php
                        $allTransitions = [
                            'accepted'   => 'Schváliť',
                            'on_hold'    => 'Pozastaviť',
                            'declined'   => 'Zamietnuť',
                            'delivered'  => 'Označiť ako doručené',
                            'downloaded' => 'Označiť ako stiahnuté',
                        ];
                        $validTransitions = array_filter(
                            $allTransitions,
                            fn($key) => $order->canTransitionTo($key),
                            ARRAY_FILTER_USE_KEY
                        );
                    @endphp

                    @if (count($validTransitions) > 0)
                        {{-- New status select --}}
                        <div class="od-form-group">
                            <label class="od-form-label" for="od-new-status">Nový stav</label>
                            <select id="od-new-status" wire:model="newStatus" class="od-form-select">
                                <option value="">— vybrať —</option>
                                @foreach ($validTransitions as $val => $label)
                                    <option value="{{ $val }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('newStatus')
                                <p class="od-form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Note --}}
                        <div class="od-form-group">
                            <label class="od-form-label" for="od-note">Poznámka (voliteľná)</label>
                            <textarea id="od-note" wire:model="note" class="od-form-textarea" placeholder="Interná poznámka k zmene…" rows="3"></textarea>
                        </div>

                        {{-- Declined reason (shown only when declined selected) --}}
                        <div class="od-form-group" x-data x-show="$wire.newStatus === 'declined'" style="display:none">
                            <label class="od-form-label" for="od-declined-reason">Dôvod zamietnutia <span style="color:var(--color-alert)">*</span></label>
                            <textarea id="od-declined-reason" wire:model="declinedReason" class="od-form-textarea" placeholder="Uveďte dôvod zamietnutia objednávky…" rows="3"></textarea>
                            @error('declinedReason')
                                <p class="od-form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <button
                            wire:click="updateStatus"
                            wire:loading.attr="disabled"
                            class="od-btn-submit"
                            :disabled="!$wire.newStatus"
                        >
                            <span wire:loading.remove wire:target="updateStatus">Uložiť zmenu</span>
                            <span wire:loading wire:target="updateStatus">Ukladám…</span>
                        </button>

                    @else
                        <p class="od-no-transitions">
                            @if (in_array($order->status, ['delivered', 'downloaded']))
                                Objednávka je uzavretá.
                            @elseif ($order->status === 'declined')
                                Zamietnutú objednávku nie je možné ďalej meniť.
                            @else
                                Žiadne dostupné prechody stavu.
                            @endif
                        </p>
                    @endif

                </div>
            </div>
        </div>

    </div>

</div>
