<div>
    {{-- Page head --}}
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem;">
        <h1 style="font-size:1.5rem; font-weight:700; color:var(--color-ink); margin:0;">Zákazníci</h1>
    </div>

    {{-- Filter bar --}}
    <div style="display:flex; gap:.75rem; margin-bottom:1rem; flex-wrap:wrap;">
        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="Hľadať podľa firmy alebo SAP ID…"
            style="flex:1; min-width:220px; padding:.5rem .75rem; border:1px solid var(--color-line); border-radius:var(--radius); font-size:.875rem; color:var(--color-ink); background:var(--color-paper); outline:none;"
        >
        <select
            wire:model.live="statusFilter"
            style="padding:.5rem .75rem; border:1px solid var(--color-line); border-radius:var(--radius); font-size:.875rem; color:var(--color-ink); background:var(--color-paper);"
        >
            <option value="">Všetky stavy</option>
            <option value="pending_invite">Čaká na pozvánku</option>
            <option value="active">Aktívny</option>
        </select>
    </div>

    {{-- Table --}}
    <div style="background:var(--color-paper); border:1px solid var(--color-line); border-radius:var(--radius-lg); overflow:hidden;">
        <table style="width:100%; border-collapse:collapse; font-size:.875rem;">
            <thead>
                <tr style="background:var(--color-soft); border-bottom:1px solid var(--color-line);">
                    <th style="padding:.625rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted); white-space:nowrap;">SAP ID</th>
                    <th style="padding:.625rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted);">Firma</th>
                    <th style="padding:.625rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted);">E-mail</th>
                    <th style="padding:.625rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted);">Stav</th>
                    <th style="padding:.625rem 1rem; text-align:right; font-weight:600; color:var(--color-ink-muted); white-space:nowrap;">Body</th>
                    <th style="padding:.625rem 1rem; text-align:right; font-weight:600; color:var(--color-ink-muted); white-space:nowrap;">Obj.</th>
                    <th style="padding:.625rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted); white-space:nowrap;">Vytvorený</th>
                    <th style="padding:.625rem 1rem; text-align:right; font-weight:600; color:var(--color-ink-muted);">Akcie</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr
                        onclick="window.location='{{ route('admin.customers.show', $customer) }}'"
                        style="border-bottom:1px solid var(--color-line); cursor:pointer; transition:background .1s;"
                        onmouseover="this.style.background='var(--color-soft)'"
                        onmouseout="this.style.background=''"
                    >
                        <td style="padding:.75rem 1rem;">
                            <span style="font-family:monospace; font-size:.8125rem; color:var(--color-ink-muted);">{{ $customer->sap_id }}</span>
                        </td>
                        <td style="padding:.75rem 1rem; font-weight:500; color:var(--color-ink);">{{ $customer->company_name }}</td>
                        <td style="padding:.75rem 1rem; color:var(--color-ink-muted);">{{ $customer->user?->email ?? '—' }}</td>
                        <td style="padding:.75rem 1rem;">
                            @if($customer->status === 'active')
                                <span style="display:inline-block; padding:.125rem .5rem; border-radius:var(--radius); font-size:.75rem; font-weight:600; background:var(--color-success-bg); color:var(--color-success);">Aktívny</span>
                            @elseif($customer->status === 'pending_invite')
                                <span style="display:inline-block; padding:.125rem .5rem; border-radius:var(--radius); font-size:.75rem; font-weight:600; background:var(--color-warn-bg); color:var(--color-warn-ink);">Čaká na pozvánku</span>
                            @else
                                <span style="display:inline-block; padding:.125rem .5rem; border-radius:var(--radius); font-size:.75rem; font-weight:600; background:var(--color-soft); color:var(--color-ink-muted);">{{ $customer->status }}</span>
                            @endif
                        </td>
                        <td style="padding:.75rem 1rem; text-align:right; font-family:monospace; font-size:.8125rem;">{{ number_format($customer->balance()) }}</td>
                        <td style="padding:.75rem 1rem; text-align:right; font-family:monospace; font-size:.8125rem;">{{ $customer->orders_count }}</td>
                        <td style="padding:.75rem 1rem; color:var(--color-ink-muted); white-space:nowrap;">{{ $customer->created_at->format('d.m.Y') }}</td>
                        <td style="padding:.75rem 1rem; text-align:right;">
                            <a
                                href="{{ route('admin.customers.show', $customer) }}"
                                onclick="event.stopPropagation()"
                                style="font-size:.8125rem; font-weight:600; color:var(--color-brand-mustard); text-decoration:none; white-space:nowrap;"
                            >Detail →</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="padding:2.5rem 1rem; text-align:center; color:var(--color-ink-muted);">
                            Žiadni zákazníci nenájdení.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($customers->hasPages())
        <div style="margin-top:1rem;">
            {{ $customers->links() }}
        </div>
    @endif
</div>
