<div>
<style>
    .ol-page { max-width: 1100px; margin: 0 auto; padding: 32px; }
    .ol-title { font-size: 28px; font-weight: 800; letter-spacing: -0.02em; margin-bottom: 4px; }
    .ol-lede { color: var(--color-ink-muted); font-size: 15px; margin-bottom: 24px; }
    .ol-chips { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 24px; }
    .ol-chip { padding: 8px 14px; border-radius: 999px; font-size: 13px; font-weight: 500; background: var(--color-paper); color: var(--color-ink); border: 1px solid var(--color-line); cursor: pointer; user-select: none; transition: all .15s; display: inline-flex; align-items: center; gap: 6px; }
    .ol-chip:hover { border-color: var(--color-ink); }
    .ol-chip.active { background: var(--color-ink); color: white; border-color: var(--color-ink); }
    .ol-chip .cnt { display: inline-block; padding: 1px 7px; background: rgba(0,0,0,0.06); border-radius: 999px; font-size: 11px; font-weight: 700; }
    .ol-chip.active .cnt { background: rgba(255,255,255,0.18); color: white; }
    .ol-list { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); overflow: hidden; }
    .ol-row { display: grid; grid-template-columns: 72px 1fr auto auto auto; gap: 20px; align-items: center; padding: 16px 24px; border-bottom: 1px solid var(--color-line); cursor: pointer; transition: background .15s; text-decoration: none; color: inherit; }
    .ol-row:last-child { border-bottom: none; }
    .ol-row:hover { background: var(--color-soft); }
    .ol-thumb { aspect-ratio: 1; border-radius: var(--radius); display: grid; place-items: center; background: linear-gradient(135deg, #ECECE9 0%, #D4D4D0 100%); overflow: hidden; flex-shrink: 0; }
    .ol-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .ol-thumb-placeholder { width: 55%; height: 55%; opacity: 0.25; }
    .ol-info h3 { font-size: 15px; font-weight: 700; margin-bottom: 3px; letter-spacing: -0.005em; }
    .ol-meta { font-size: 12px; color: var(--color-ink-muted); display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
    .ol-badge-col { display: flex; justify-content: flex-end; }
    .ol-cost { font-weight: 800; font-size: 17px; white-space: nowrap; text-align: right; }
    .ol-cost::after { content: " b"; font-size: 12px; color: var(--color-ink-muted); font-weight: 600; }
    .ol-action { display: flex; justify-content: flex-end; }
    .ol-content-btn { display: inline-flex; align-items: center; gap: 6px; padding: 7px 13px; background: var(--color-ink); color: white; border-radius: var(--radius); font-weight: 600; font-size: 12px; text-decoration: none; white-space: nowrap; transition: opacity .15s; }
    .ol-content-btn:hover { opacity: .82; }
    .ol-empty { text-align: center; padding: 64px 24px; color: var(--color-ink-muted); font-size: 15px; }
    .ol-empty a { color: var(--color-ink); font-weight: 600; }
    @media (max-width: 700px) {
        .ol-row { grid-template-columns: 56px 1fr auto; }
        .ol-cost { display: none; }
        .ol-action { display: none; }
        .ol-page { padding: 20px 16px; }
    }
</style>

<div class="ol-page">
    @if(session('success'))
        <div class="flash-success" style="margin-bottom:20px;">{{ session('success') }}</div>
    @endif

    <h1 class="ol-title">{{ __('orders.title') }}</h1>
    <p class="ol-lede">Sledujte stav vašich objednaných bonusov.</p>

    <div class="ol-chips">
        <button wire:click="$set('filter', '')" class="ol-chip {{ $filter === '' ? 'active' : '' }}">
            Všetko <span class="cnt">{{ $total }}</span>
        </button>
        @foreach(['pending' => 'Čaká', 'on_hold' => 'Pozastavené', 'accepted' => 'Schválené', 'declined' => 'Zamietnuté', 'delivered' => 'Doručené', 'downloaded' => 'Stiahnuté'] as $status => $label)
            @if(($counts[$status] ?? 0) > 0)
            <button wire:click="$set('filter', '{{ $status }}')" class="ol-chip {{ $filter === $status ? 'active' : '' }}">
                {{ $label }} <span class="cnt">{{ $counts[$status] }}</span>
            </button>
            @endif
        @endforeach
    </div>

    <div class="ol-list">
        @forelse($orders as $order)
        @php
            $isDigitalActive = in_array($order->status, ['accepted', 'downloaded']) && $order->bonus?->isDigital();
        @endphp
        <div
            class="ol-row"
            onclick="window.location='{{ route('app.orders.show', $order) }}'"
            role="link"
            tabindex="0"
            onkeydown="if(event.key==='Enter')window.location='{{ route('app.orders.show', $order) }}'"
        >
            <div class="ol-thumb">
                @if($order->bonus?->hasMedia('hero'))
                    <img src="{{ $order->bonus->getFirstMediaUrl('hero') }}" alt="{{ $order->bonus->name }}">
                @else
                    <svg class="ol-thumb-placeholder" viewBox="0 0 100 100"><rect x="10" y="20" width="80" height="60" rx="4" fill="currentColor"/></svg>
                @endif
            </div>

            <div class="ol-info">
                <h3>{{ $order->bonus?->name ?? 'Bonus' }}</h3>
                <div class="ol-meta">
                    <span>{{ $order->created_at->translatedFormat('j. M Y') }}</span>
                    @if($order->variant_selected)
                        <span>·</span>
                        <span>{{ $order->variant_selected }}</span>
                    @endif
                    @if($order->bonus?->isDigital())
                        <span>·</span>
                        <span style="color:#1B4FA0; font-weight:600;">Digitálny</span>
                    @endif
                </div>
            </div>

            <div class="ol-badge-col">
                <span class="badge badge-{{ str_replace('_', '-', $order->status) }}">
                    {{ __('orders.status.' . $order->status) }}
                </span>
            </div>

            <div class="ol-cost">{{ number_format($order->pointsSpend?->amount ?? 0) }}</div>

            <div class="ol-action">
                @if($isDigitalActive)
                    <a
                        href="{{ route('app.content.show', $order) }}"
                        class="ol-content-btn"
                        onclick="event.stopPropagation()"
                    >
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                        Otvoriť
                    </a>
                @endif
            </div>
        </div>
        @empty
        <div class="ol-empty">
            {{ __('orders.empty') }}
            <a href="{{ route('app.catalog') }}">Prejsť do katalógu →</a>
        </div>
        @endforelse
    </div>
</div>
</div>
