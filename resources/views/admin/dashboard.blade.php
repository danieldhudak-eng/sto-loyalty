@extends('layouts.admin')

@section('content')
    <div class="a-page-head">
        <div>
            <div class="a-title">Prehľad</div>
        </div>
    </div>

    <div class="a-tiles" style="grid-template-columns: repeat(3, 1fr);">
        <div class="a-tile">
            <div class="a-tile-label">Zákazníci celkom</div>
            <div class="a-tile-val">{{ number_format($stats['customers_total']) }}</div>
        </div>
        <div class="a-tile">
            <div class="a-tile-label">Aktívni zákazníci</div>
            <div class="a-tile-val">{{ number_format($stats['customers_active']) }}</div>
        </div>
        <div class="a-tile {{ $stats['orders_pending'] > 0 ? 'warn' : '' }}">
            <div class="a-tile-label">Čakajúce objednávky</div>
            <div class="a-tile-val">{{ number_format($stats['orders_pending']) }}</div>
        </div>
    </div>

    {{-- Pending orders --}}
    <div class="a-table-card">
        <div class="a-card-head">
            <span>Čakajúce objednávky</span>
            <a href="{{ route('admin.orders.index') }}" class="a-btn a-btn-secondary" style="font-size: 12px; padding: 6px 12px;">
                Všetky objednávky →
            </a>
        </div>
        <table class="a-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Zákazník</th>
                    <th>Bonus</th>
                    <th>Body</th>
                    <th>Dátum</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingOrders as $order)
                    <tr>
                        <td class="mono" style="color: var(--color-ink-muted);">#{{ $order->id }}</td>
                        <td>
                            <div class="strong-line">{{ $order->customer?->company_name ?? '—' }}</div>
                            <div style="font-size: 12px; color: var(--color-ink-muted);">{{ $order->customer?->sap_id }}</div>
                        </td>
                        <td>{{ $order->bonus?->name ?? '—' }}</td>
                        <td class="mono">{{ number_format($order->pointsSpend?->amount ?? 0) }}</td>
                        <td class="mono">{{ $order->created_at?->format('d.m.Y H:i') }}</td>
                        <td style="text-align: right;">
                            <a href="{{ route('admin.orders.show', $order) }}" class="a-btn a-btn-secondary" style="font-size: 12px; padding: 4px 10px;">Detail →</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--color-ink-muted); padding: 32px 14px;">
                            Žiadne čakajúce objednávky
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Recently processed orders --}}
    @if($recentOrders->isNotEmpty())
    <div class="a-table-card" style="margin-top: 1.5rem;">
        <div class="a-card-head">
            <span>Posledné vybavené</span>
        </div>
        <table class="a-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Zákazník</th>
                    <th>Bonus</th>
                    <th>Stav</th>
                    <th>Dátum</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                    <tr>
                        <td class="mono" style="color: var(--color-ink-muted);">#{{ $order->id }}</td>
                        <td>{{ $order->customer?->company_name ?? '—' }}</td>
                        <td>{{ $order->bonus?->name ?? '—' }}</td>
                        <td>
                            <span class="a-badge a-badge-{{ $order->status }}">
                                {{ __('orders.status.' . $order->status) }}
                            </span>
                        </td>
                        <td class="mono">{{ $order->updated_at?->format('d.m.Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
@endsection
