<div>
<style>
    .od-page { max-width: 980px; margin: 0 auto; padding: 32px; }
    .od-back { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: var(--color-ink-muted); text-decoration: none; margin-bottom: 16px; }
    .od-back:hover { color: var(--color-ink); }
    .od-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 24px; gap: 16px; flex-wrap: wrap; }
    .od-title { font-size: 28px; font-weight: 800; letter-spacing: -0.02em; margin-bottom: 4px; }
    .od-subtitle { font-size: 13px; color: var(--color-ink-muted); }
    .od-grid { display: grid; grid-template-columns: 1fr 340px; gap: 24px; align-items: start; }
    @media (max-width: 800px) { .od-grid { grid-template-columns: 1fr; } .od-page { padding: 20px 16px; } }
    .od-card { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); overflow: hidden; }
    .od-card + .od-card { margin-top: 16px; }
    .od-card-head { padding: 14px 20px; border-bottom: 1px solid var(--color-line); font-weight: 700; font-size: 14px; }
    .od-card-body { padding: 20px; }
    .od-bonus-row { display: grid; grid-template-columns: 100px 1fr; gap: 16px; align-items: center; }
    .od-thumb { aspect-ratio: 1; border-radius: var(--radius); background: linear-gradient(135deg, #ECECE9 0%, #D4D4D0 100%); display: grid; place-items: center; overflow: hidden; }
    .od-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .od-thumb-placeholder { width: 55%; height: 55%; opacity: 0.25; }
    .od-bonus-name { font-weight: 700; font-size: 17px; margin-bottom: 6px; }
    .od-bonus-meta { font-size: 13px; color: var(--color-ink-muted); }
    .od-spec-table { width: 100%; border-collapse: collapse; font-size: 14px; }
    .od-spec-table tr td { padding: 11px 0; border-bottom: 1px solid var(--color-line); }
    .od-spec-table tr:last-child td { border-bottom: none; }
    .od-spec-table td:first-child { color: var(--color-ink-muted); width: 40%; }
    .od-spec-table td:last-child { font-weight: 600; }
    .od-status-sidebar { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); padding: 24px; position: sticky; top: 32px; }
    .od-status-sidebar h3 { font-size: 16px; font-weight: 700; margin-bottom: 16px; }
    .od-status-row { display: flex; align-items: center; gap: 10px; padding: 10px 0; border-bottom: 1px solid var(--color-line); }
    .od-status-row:last-child { border-bottom: none; }
    .od-status-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
    .od-status-dot.pending { background: var(--color-warn-line); }
    .od-status-dot.on_hold { background: #1B4FA0; }
    .od-status-dot.accepted, .od-status-dot.delivered, .od-status-dot.downloaded { background: var(--color-success); }
    .od-status-dot.declined { background: var(--color-alert); }
    .od-status-label { font-size: 13px; }
    .od-status-date { font-size: 12px; color: var(--color-ink-muted); }
    .od-points-block { margin-top: 16px; padding: 16px; background: var(--color-soft); border-radius: var(--radius); }
    .od-points-label { font-size: 12px; color: var(--color-ink-muted); margin-bottom: 4px; }
    .od-points-val { font-size: 24px; font-weight: 800; letter-spacing: -0.02em; }
    .od-points-val::after { content: " b"; font-size: 13px; color: var(--color-ink-muted); font-weight: 600; }
    .od-download-btn { display: block; width: 100%; margin-top: 20px; padding: 14px; background: var(--color-brand); color: var(--color-ink); border: none; border-radius: var(--radius); font-weight: 700; font-size: 14px; cursor: pointer; text-align: center; text-decoration: none; transition: background .15s; font-family: inherit; }
    .od-download-btn:hover { background: var(--color-brand-dark); }
    .od-refund-note { margin-top: 16px; padding: 12px 14px; background: var(--color-success-bg); color: var(--color-success); border-radius: var(--radius); font-size: 13px; }
    .od-admin-note { margin-top: 16px; padding: 12px 14px; border-radius: var(--radius); font-size: 13px; }
    .od-admin-note.declined { background: var(--color-alert-bg); color: var(--color-alert); }
    .od-admin-note.on_hold { background: var(--color-info-bg); color: var(--color-info-ink); }
</style>

<div class="od-page">
    <a href="{{ route('app.orders') }}" class="od-back">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Moje objednávky
    </a>

    <div class="od-header">
        <div>
            <h1 class="od-title">{{ $order->bonus?->name ?? 'Objednávka' }}</h1>
            <div class="od-subtitle">Objednávka #{{ $order->id }} · {{ $order->created_at->translatedFormat('j. M Y') }}</div>
        </div>
        <span class="badge badge-{{ str_replace('_', '-', $order->status) }}">
            {{ __('orders.status.' . $order->status) }}
        </span>
    </div>

    <div class="od-grid">
        <div>
            <div class="od-card">
                <div class="od-card-head">Detail bonusu</div>
                <div class="od-card-body">
                    <div class="od-bonus-row">
                        <div class="od-thumb">
                            @if($order->bonus?->hasMedia('hero'))
                                <img src="{{ $order->bonus->getFirstMediaUrl('hero') }}" alt="{{ $order->bonus->name }}">
                            @else
                                <svg class="od-thumb-placeholder" viewBox="0 0 100 100"><rect x="10" y="20" width="80" height="60" rx="4" fill="currentColor"/></svg>
                            @endif
                        </div>
                        <div>
                            <div class="od-bonus-name">{{ $order->bonus?->name }}</div>
                            <div class="od-bonus-meta">
                                {{ $order->bonus?->category?->name }}
                                @if($order->bonus?->isDigital()) · Digitálny @else · Fyzický @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="od-card">
                <div class="od-card-head">Detaily objednávky</div>
                <div class="od-card-body">
                    <table class="od-spec-table">
                        @if($order->variant_selected)
                        <tr><td>Veľkosť</td><td>{{ $order->variant_selected }}</td></tr>
                        @endif
                        <tr><td>Počet</td><td>{{ $order->quantity }}</td></tr>
                        <tr><td>Dátum objednávky</td><td>{{ $order->created_at->translatedFormat('j. M Y, H:i') }}</td></tr>
                        @if($order->accepted_at)
                        <tr><td>Schválené</td><td>{{ $order->accepted_at->translatedFormat('j. M Y') }}</td></tr>
                        @endif
                        @if($order->delivered_at)
                        <tr><td>Doručené</td><td>{{ $order->delivered_at->translatedFormat('j. M Y') }}</td></tr>
                        @endif
                        @if($order->declined_at)
                        <tr><td>Zamietnuté</td><td>{{ $order->declined_at->translatedFormat('j. M Y') }}</td></tr>
                        @endif
                        @if(!$order->bonus?->isDigital() && $order->delivery_address)
                        <tr>
                            <td>Adresa doručenia</td>
                            <td>{{ implode(', ', array_filter((array)$order->delivery_address)) }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>

            @if($order->admin_note || $order->declined_reason)
            <div class="od-admin-note {{ $order->status }}">
                @if($order->declined_reason)
                    <strong>Dôvod zamietnutia:</strong> {{ $order->declined_reason }}
                @elseif($order->admin_note)
                    <strong>Poznámka:</strong> {{ $order->admin_note }}
                @endif
            </div>
            @endif
        </div>

        <div class="od-status-sidebar">
            <h3>Stav objednávky</h3>

            <div class="od-status-row">
                <div class="od-status-dot {{ $order->status === 'pending' ? 'pending' : 'accepted' }}"></div>
                <div>
                    <div class="od-status-label">Podaná</div>
                    <div class="od-status-date">{{ $order->created_at->translatedFormat('j. M Y') }}</div>
                </div>
            </div>

            @if(in_array($order->status, ['accepted', 'delivered', 'downloaded']))
            <div class="od-status-row">
                <div class="od-status-dot accepted"></div>
                <div>
                    <div class="od-status-label">Schválená</div>
                    @if($order->accepted_at)
                        <div class="od-status-date">{{ $order->accepted_at->translatedFormat('j. M Y') }}</div>
                    @endif
                </div>
            </div>
            @endif

            @if($order->status === 'on_hold')
            <div class="od-status-row">
                <div class="od-status-dot on_hold"></div>
                <div><div class="od-status-label">Pozastavená</div></div>
            </div>
            @endif

            @if($order->status === 'declined')
            <div class="od-status-row">
                <div class="od-status-dot declined"></div>
                <div>
                    <div class="od-status-label">Zamietnutá</div>
                    @if($order->declined_at)
                        <div class="od-status-date">{{ $order->declined_at->translatedFormat('j. M Y') }}</div>
                    @endif
                </div>
            </div>
            @endif

            @if(in_array($order->status, ['delivered', 'downloaded']))
            <div class="od-status-row">
                <div class="od-status-dot accepted"></div>
                <div>
                    <div class="od-status-label">{{ $order->status === 'downloaded' ? 'Stiahnutá' : 'Doručená' }}</div>
                    @if($order->delivered_at)
                        <div class="od-status-date">{{ $order->delivered_at->translatedFormat('j. M Y') }}</div>
                    @endif
                </div>
            </div>
            @endif

            <div class="od-points-block">
                <div class="od-points-label">Odpočítané body</div>
                <div class="od-points-val">{{ number_format($order->pointsSpend?->amount ?? 0) }}</div>
            </div>

            @if($order->refundCredit)
                <div class="od-refund-note">{{ __('orders.refunded') }} — {{ number_format($order->refundCredit->amount_initial) }} bodov vrátených.</div>
            @endif

            @if(in_array($order->status, ['accepted', 'downloaded']) && $order->bonus?->isDigital())
                <a href="{{ route('app.content.show', $order) }}" class="od-download-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right:6px"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                    Otvoriť obsah
                    @if($order->download_count > 0)
                        ({{ $order->download_count }}×)
                    @endif
                </a>
            @endif
        </div>
    </div>
</div>
</div>
