@extends('layouts.customer', ['title' => __('nav.dashboard')])

@section('content')
@php
    $balance     = $customer->balance();
    $expiring    = $customer->pointsCredits()
                    ->where('expires_at', '>', now())
                    ->where('expires_at', '<=', now()->addDays(30))
                    ->whereNull('expired_at')
                    ->where('amount_remaining', '>', 0)
                    ->get();
    $expiringAmt = $expiring->sum('amount_remaining');
    $soonest     = $expiring->sortBy('expires_at')->first();

    $credits = $customer->pointsCredits()->latest('credited_at')->limit(5)->get()
        ->map(fn($c) => ['type' => 'credit', 'amount' => $c->amount_initial, 'date' => $c->credited_at, 'label' => match($c->source) {
            'import' => 'Prípis zo SAP importu',
            'refund' => 'Vrátenie bodov',
            default  => 'Manuálna úprava',
        }]);
    $spends = $customer->pointsSpends()->with('order.bonus')->latest()->limit(5)->get()
        ->map(fn($s) => ['type' => 'spend', 'amount' => $s->amount, 'date' => $s->created_at, 'label' => match($s->type) {
            'order'  => 'Objednávka' . ($s->order?->bonus ? ' — ' . $s->order->bonus->name : ''),
            'storno' => 'Storno z importu',
            'expiry' => 'Expirácia bodov',
            default  => 'Odpočet bodov',
        }]);
    $ledger = $credits->concat($spends)->sortByDesc('date')->take(8);

    $recentOrders = $customer->orders()->with(['bonus', 'pointsSpend'])->latest()->limit(4)->get();
@endphp

<style>
    .db-page { max-width: 1280px; margin: 0 auto; padding: 32px; }
    .db-promo { position: relative; border-radius: var(--radius-lg); overflow: hidden; margin-bottom: 28px; min-height: 180px; display: flex; align-items: center; background: var(--color-ink); }
    .db-promo-bg { position: absolute; inset: 0; background: linear-gradient(120deg, #1a1a18 0%, #2d2d28 40%, #1B4FA0 100%); opacity: .97; }
    .db-promo-accent { position: absolute; right: 0; top: 0; bottom: 0; width: 45%; background: linear-gradient(135deg, transparent 0%, var(--color-brand) 60%, #FFE566 100%); opacity: .18; clip-path: polygon(18% 0, 100% 0, 100% 100%, 0 100%); }
    .db-promo-dot { position: absolute; right: 10%; top: 50%; transform: translateY(-50%); width: 260px; height: 260px; border-radius: 50%; background: var(--color-brand); opacity: .06; }
    .db-promo-content { position: relative; z-index: 2; padding: 36px 44px; display: flex; align-items: center; gap: 40px; width: 100%; justify-content: space-between; flex-wrap: wrap; }
    .db-promo-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: var(--color-brand); margin-bottom: 8px; }
    .db-promo-title { font-size: 30px; font-weight: 800; letter-spacing: -.025em; color: #fff; line-height: 1.15; margin-bottom: 10px; }
    .db-promo-sub { font-size: 14px; color: rgba(255,255,255,.65); line-height: 1.5; max-width: 420px; }
    .db-promo-cta { display: inline-block; margin-top: 20px; padding: 12px 26px; background: var(--color-brand); color: var(--color-ink); border-radius: var(--radius); font-weight: 700; font-size: 14px; text-decoration: none; transition: background .15s, transform .15s; white-space: nowrap; }
    .db-promo-cta:hover { background: #FFE566; transform: translateY(-1px); }
    .db-promo-badge { flex-shrink: 0; text-align: center; }
    .db-promo-badge-num { font-size: 72px; font-weight: 900; letter-spacing: -.04em; color: var(--color-brand); line-height: 1; }
    .db-promo-badge-label { font-size: 12px; color: rgba(255,255,255,.5); font-weight: 600; letter-spacing: .04em; text-transform: uppercase; margin-top: 2px; }
    @media (max-width: 700px) { .db-promo-badge { display: none; } .db-promo-content { padding: 28px 24px; } .db-promo-title { font-size: 22px; } }
    .db-title { font-size: 28px; font-weight: 800; letter-spacing: -0.02em; margin-bottom: 4px; }
    .db-lede  { color: var(--color-ink-muted); font-size: 15px; }
    .db-hero { margin-top: 24px; background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); padding: 32px; display: grid; grid-template-columns: 1fr auto; gap: 32px; align-items: center; position: relative; overflow: hidden; }
    .db-hero::before { content: ""; position: absolute; top: 0; right: 0; bottom: 0; width: 240px; background: linear-gradient(135deg, var(--color-brand-tint) 0%, var(--color-brand) 100%); clip-path: polygon(40% 0, 100% 0, 100% 100%, 0 100%); opacity: 0.5; }
    .db-hero-content { position: relative; z-index: 2; }
    .db-hero h2 { font-size: 12px; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-ink-muted); margin-bottom: 8px; font-weight: 600; }
    .db-balance-num { font-size: 64px; font-weight: 800; letter-spacing: -0.04em; line-height: 1; margin-bottom: 8px; }
    .db-balance-num span { font-size: 18px; font-weight: 600; color: var(--color-ink-muted); margin-left: 8px; letter-spacing: 0; }
    .db-hero-cta { position: relative; z-index: 2; display: flex; flex-direction: column; gap: 8px; }
    .db-expiring { margin-top: 16px; padding: 12px 16px; background: var(--color-warn-bg); color: var(--color-warn-ink); border-radius: var(--radius); font-size: 13px; display: flex; align-items: center; gap: 10px; border-left: 3px solid var(--color-warn-line); }
    .db-two { display: grid; grid-template-columns: 1.2fr 1fr; gap: 24px; margin-top: 32px; }
    .db-section-head { display: flex; align-items: baseline; justify-content: space-between; margin-bottom: 16px; }
    .db-section-head h3 { font-size: 20px; font-weight: 700; letter-spacing: -0.01em; }
    .db-section-head a { color: var(--color-ink-muted); text-decoration: none; font-size: 13px; font-weight: 500; }
    .db-section-head a:hover { color: var(--color-ink); }
    .db-ledger { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); overflow: hidden; }
    .db-ledger-row { display: grid; grid-template-columns: 36px 1fr auto; gap: 14px; align-items: center; padding: 14px 20px; border-bottom: 1px solid var(--color-line); }
    .db-ledger-row:last-child { border-bottom: none; }
    .db-icon { width: 36px; height: 36px; border-radius: 50%; display: grid; place-items: center; flex-shrink: 0; }
    .db-icon.in  { background: var(--color-success-bg); color: var(--color-success); }
    .db-icon.out { background: var(--color-alert-bg);   color: var(--color-alert); }
    .db-ledger-text strong { display: block; font-size: 13.5px; font-weight: 600; margin-bottom: 2px; }
    .db-ledger-text .meta  { font-size: 12px; color: var(--color-ink-muted); }
    .db-ledger-amount { font-weight: 700; font-size: 15px; }
    .db-ledger-amount.in  { color: var(--color-success); }
    .db-ledger-amount.out { color: var(--color-alert); }
    .db-orders { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); overflow: hidden; }
    .db-order-row { display: grid; grid-template-columns: 1fr auto auto; gap: 12px; align-items: center; padding: 14px 20px; border-bottom: 1px solid var(--color-line); text-decoration: none; color: inherit; }
    .db-order-row:last-child { border-bottom: none; }
    .db-order-row:hover { background: var(--color-soft); }
    .db-order-name { font-size: 14px; font-weight: 600; margin-bottom: 2px; }
    .db-order-meta { font-size: 12px; color: var(--color-ink-muted); }
    .db-order-cost { font-weight: 700; font-size: 14px; color: var(--color-ink-muted); white-space: nowrap; }
    @media (max-width: 900px) { .db-two { grid-template-columns: 1fr; } .db-hero { grid-template-columns: 1fr; } .db-balance-num { font-size: 48px; } }
</style>

<div class="db-page">
    {{-- Marketing / promo banner --}}
    <div class="db-promo">
        <div class="db-promo-bg"></div>
        <div class="db-promo-accent"></div>
        <div class="db-promo-dot"></div>
        <div class="db-promo-content">
            <div>
                <div class="db-promo-eyebrow">Novinky & Akcie</div>
                <div class="db-promo-title">Nové bonusy na jar 2025 🎉</div>
                <div class="db-promo-sub">Objavte rozšírený katalóg — digitálne kurzy, prémiové dárčekové sety a exkluzívne partneri. Vymeňte body ešte dnes.</div>
                <a href="{{ route('app.catalog') }}" class="db-promo-cta">Prezrieť katalóg</a>
            </div>
            <div class="db-promo-badge">
                <div class="db-promo-badge-num">+12</div>
                <div class="db-promo-badge-label">Nových bonusov</div>
            </div>
        </div>
    </div>

    <h1 class="db-title">Vitajte späť, {{ $customer->company_name }}.</h1>
    <p class="db-lede">Tu je váš prehľad bodov a objednávok.</p>

    <section class="db-hero">
        <div class="db-hero-content">
            <h2>Aktuálny stav bodov</h2>
            <div class="db-balance-num">{{ number_format($balance) }}<span>bodov</span></div>
            @if($expiringAmt > 0 && $soonest)
            <div class="db-expiring">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span><strong>{{ number_format($expiringAmt) }} bodov</strong> vám expiruje o {{ (int) now()->diffInDays($soonest->expires_at) }} dní ({{ $soonest->expires_at->translatedFormat('j. M Y') }}). Stihnite si vybrať bonus.</span>
            </div>
            @endif
        </div>
        <div class="db-hero-cta">
            <a href="{{ route('app.catalog') }}" class="btn-primary">Prejsť do katalógu</a>
            <a href="{{ route('app.orders') }}" class="btn-secondary">Moje objednávky</a>
        </div>
    </section>

    <div class="db-two">
        <section>
            <div class="db-section-head">
                <h3>Posledné pohyby bodov</h3>
            </div>
            <div class="db-ledger">
                @forelse($ledger as $entry)
                <div class="db-ledger-row">
                    <div class="db-icon {{ $entry['type'] === 'credit' ? 'in' : 'out' }}">
                        @if($entry['type'] === 'credit')
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
                        @else
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
                        @endif
                    </div>
                    <div class="db-ledger-text">
                        <strong>{{ $entry['label'] }}</strong>
                        <div class="meta">{{ $entry['date']->translatedFormat('j. M Y') }}</div>
                    </div>
                    <div class="db-ledger-amount {{ $entry['type'] === 'credit' ? 'in' : 'out' }}">
                        {{ $entry['type'] === 'credit' ? '+' : '−' }}{{ number_format($entry['amount']) }}
                    </div>
                </div>
                @empty
                <div style="padding: 24px; text-align: center; color: var(--color-ink-muted); font-size: 14px;">Zatiaľ žiadne pohyby.</div>
                @endforelse
            </div>
        </section>

        <section>
            <div class="db-section-head">
                <h3>Posledné objednávky</h3>
                <a href="{{ route('app.orders') }}">Všetky →</a>
            </div>
            <div class="db-orders">
                @forelse($recentOrders as $order)
                <a href="{{ route('app.orders.show', $order) }}" class="db-order-row">
                    <div>
                        <div class="db-order-name">{{ $order->bonus?->name ?? 'Bonus' }}</div>
                        <div class="db-order-meta">{{ $order->created_at->translatedFormat('j. M Y') }}</div>
                    </div>
                    <div class="db-order-cost">{{ number_format($order->pointsSpend?->amount ?? 0) }} b</div>
                    <span class="badge badge-{{ $order->status }}">{{ __('orders.status.' . $order->status) }}</span>
                </a>
                @empty
                <div style="padding: 24px; text-align: center; color: var(--color-ink-muted); font-size: 14px;">
                    Zatiaľ žiadne objednávky. <a href="{{ route('app.catalog') }}" style="color: var(--color-ink); font-weight:600;">Katalóg →</a>
                </div>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
