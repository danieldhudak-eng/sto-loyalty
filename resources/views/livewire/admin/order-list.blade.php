<style>
.ol-page { font-family: var(--font-body); color: var(--color-ink); }
.ol-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; }
.ol-title { font-size: 1.5rem; font-weight: 700; color: var(--color-ink); margin: 0; }

/* Flash */
.ol-flash { display: flex; align-items: flex-start; gap: .6rem; padding: .85rem 1rem; border-radius: var(--radius); margin-bottom: 1.25rem; font-size: .9rem; }
.ol-flash--success { background: var(--color-success-bg); color: var(--color-success); border: 1px solid var(--color-success); }
.ol-flash--error   { background: var(--color-alert-bg);   color: var(--color-alert);   border: 1px solid var(--color-alert); }

/* Filter bar */
.ol-filter-bar { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem; flex-wrap: wrap; }
.ol-tabs { display: flex; gap: .25rem; flex-wrap: wrap; }
.ol-tab {
    padding: .4rem .85rem; border-radius: var(--radius); border: 1px solid var(--color-line);
    background: var(--color-paper); color: var(--color-ink-muted);
    font-size: .82rem; font-weight: 500; cursor: pointer;
    transition: background .12s, color .12s, border-color .12s;
    white-space: nowrap;
}
.ol-tab:hover { border-color: var(--color-brand); color: var(--color-brand); }
.ol-tab--active { background: var(--color-brand); color: #fff; border-color: var(--color-brand); }
.ol-tab-count { display: inline-block; background: rgba(255,255,255,.25); border-radius: 99px; padding: .05rem .4rem; font-size: .72rem; margin-left: .3rem; }
.ol-tab:not(.ol-tab--active) .ol-tab-count { background: var(--color-soft); color: var(--color-ink-muted); }

.ol-search {
    flex: 0 0 260px; padding: .45rem .8rem;
    border: 1px solid var(--color-line); border-radius: var(--radius);
    background: var(--color-paper); color: var(--color-ink);
    font-size: .875rem; outline: none;
    transition: border-color .15s;
}
.ol-search:focus { border-color: var(--color-brand); }

/* Table */
.ol-table-wrap { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); overflow: hidden; }
table.ol-table { width: 100%; border-collapse: collapse; font-size: .875rem; }
.ol-table thead { background: var(--color-soft); }
.ol-table th { padding: .65rem 1rem; text-align: left; font-weight: 600; color: var(--color-ink-muted); font-size: .78rem; text-transform: uppercase; letter-spacing: .04em; white-space: nowrap; }
.ol-table th.right, .ol-table td.right { text-align: right; }
.ol-table td { padding: .75rem 1rem; border-top: 1px solid var(--color-line); vertical-align: middle; }
.ol-table tbody tr { cursor: pointer; transition: background .1s; }
.ol-table tbody tr:hover td { background: var(--color-soft); }

.ol-id    { font-weight: 600; color: var(--color-ink-muted); font-size: .82rem; }
.ol-co    { font-weight: 500; }
.ol-sap   { font-size: .78rem; color: var(--color-ink-muted); margin-top: .1rem; }
.ol-bonus { font-size: .875rem; }

/* Status badges */
.badge { display: inline-block; padding: .2rem .55rem; border-radius: 99px; font-size: .75rem; font-weight: 600; white-space: nowrap; }
.badge--orange  { background: var(--color-warn-bg);    color: var(--color-warn-ink); }
.badge--green   { background: var(--color-success-bg); color: var(--color-success); }
.badge--red     { background: var(--color-alert-bg);   color: var(--color-alert); }
.badge--blue    { background: var(--color-info-bg);    color: var(--color-info-ink); }

/* Actions */
.ol-actions { display: flex; align-items: center; gap: .5rem; white-space: nowrap; }
.ol-action-link { font-size: .82rem; font-weight: 600; text-decoration: none; padding: .25rem .6rem; border-radius: var(--radius); border: 1px solid transparent; }
.ol-action-approve { color: var(--color-success); border-color: var(--color-success); }
.ol-action-approve:hover { background: var(--color-success-bg); }
.ol-action-decline { color: var(--color-alert); border-color: var(--color-alert); }
.ol-action-decline:hover { background: var(--color-alert-bg); }

/* Pagination */
.ol-pagination { margin-top: 1.25rem; }
</style>

<div class="ol-page">

    {{-- Flash messages --}}
    @if (session()->has('success'))
        <div class="ol-flash ol-flash--success">&#10003; {{ session('success') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="ol-flash ol-flash--error">{{ session('error') }}</div>
    @endif

    {{-- Page head --}}
    <div class="ol-head">
        <h1 class="ol-title">Objednávky</h1>
    </div>

    {{-- Filter bar --}}
    <div class="ol-filter-bar">
        <div class="ol-tabs">
            @php
                $tabs = [
                    ''           => 'Všetky',
                    'pending'    => 'Čakajúce',
                    'on_hold'    => 'Pozastavené',
                    'accepted'   => 'Schválené',
                    'declined'   => 'Zamietnuté',
                    'delivered'  => 'Doručené',
                    'downloaded' => 'Stiahnuté',
                ];
            @endphp
            @foreach ($tabs as $val => $label)
                <button
                    wire:click="$set('status', '{{ $val }}')"
                    class="ol-tab {{ $status === $val ? 'ol-tab--active' : '' }}"
                >
                    {{ $label }}
                    @if ($val === '' )
                        <span class="ol-tab-count">{{ $counts->sum() }}</span>
                    @elseif (isset($counts[$val]))
                        <span class="ol-tab-count">{{ $counts[$val] }}</span>
                    @endif
                </button>
            @endforeach
        </div>

        <input
            type="search"
            wire:model.live.debounce.300ms="search"
            placeholder="Hľadať firmu alebo SAP ID…"
            class="ol-search"
        >
    </div>

    {{-- Table --}}
    <div class="ol-table-wrap">
        <table class="ol-table">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Zákazník</th>
                    <th>Bonus</th>
                    <th class="right">Bodov</th>
                    <th>Stav</th>
                    <th>Dátum</th>
                    <th>Akcie</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    @php
                        $badgeClass = match($order->status) {
                            'pending'    => 'badge--orange',
                            'accepted'   => 'badge--green',
                            'declined'   => 'badge--red',
                            'on_hold'    => 'badge--blue',
                            'delivered'  => 'badge--green',
                            'downloaded' => 'badge--blue',
                            default      => 'badge--blue',
                        };
                        $badgeLabel = match($order->status) {
                            'pending'    => 'Čaká',
                            'accepted'   => 'Schválená',
                            'declined'   => 'Zamietnutá',
                            'on_hold'    => 'Pozastavená',
                            'delivered'  => 'Doručená',
                            'downloaded' => 'Stiahnutá',
                            default      => $order->status,
                        };
                    @endphp
                    <tr onclick="window.location='{{ route('admin.orders.show', $order) }}'">
                        <td class="ol-id">#{{ $order->id }}</td>
                        <td>
                            <div class="ol-co">{{ $order->customer?->company_name ?? '—' }}</div>
                            @if ($order->customer?->sap_id)
                                <div class="ol-sap">{{ $order->customer->sap_id }}</div>
                            @endif
                        </td>
                        <td class="ol-bonus">{{ $order->bonus?->name ?? '—' }}</td>
                        <td class="right" style="font-variant-numeric:tabular-nums; font-weight:600;">
                            {{ number_format($order->pointsSpend?->amount ?? $order->points_amount ?? 0) }}
                        </td>
                        <td>
                            <span class="badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                        </td>
                        <td style="color:var(--color-ink-muted); font-size:.82rem; white-space:nowrap;">
                            {{ $order->created_at->format('d.m.Y') }}
                        </td>
                        <td onclick="event.stopPropagation()">
                            <div class="ol-actions">
                                @if ($order->status === 'pending')
                                    <a href="{{ route('admin.orders.show', $order) }}" class="ol-action-link ol-action-approve">&#10003; Schváliť</a>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="ol-action-link ol-action-decline">&#10007; Zamietnuť</a>
                                @else
                                    <a href="{{ route('admin.orders.show', $order) }}" style="color:var(--color-brand); font-size:.82rem; text-decoration:none;">Detail →</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:2.5rem 1rem; color:var(--color-ink-muted);">
                            @if ($search || $status)
                                Žiadne objednávky zodpovedajúce filtru.
                            @else
                                Žiadne objednávky.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($orders->hasPages())
        <div class="ol-pagination">
            {{ $orders->links() }}
        </div>
    @endif

</div>
