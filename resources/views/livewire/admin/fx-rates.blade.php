<div>
    {{-- Page head --}}
    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:.75rem; margin-bottom:1.5rem;">
        <h1 style="font-size:1.5rem; font-weight:700; color:var(--color-ink); margin:0;">Kurzy mien</h1>
        <form method="POST" action="{{ route('admin.fx.refresh') }}" style="margin:0;">
            @csrf
            <button
                type="submit"
                style="padding:.5rem 1.125rem; background:var(--color-brand); color:var(--color-brand-mustard); border:none; border-radius:var(--radius); font-size:.875rem; font-weight:600; cursor:pointer; white-space:nowrap;"
                onmouseover="this.style.background='var(--color-brand-dark)'"
                onmouseout="this.style.background='var(--color-brand)'"
            >Aktualizovať z ECB</button>
        </form>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div style="padding:.75rem 1rem; background:var(--color-success-bg); color:var(--color-success); border-radius:var(--radius); margin-bottom:1rem; font-size:.875rem; font-weight:500;">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="padding:.75rem 1rem; background:var(--color-alert-bg); color:var(--color-alert); border-radius:var(--radius); margin-bottom:1rem; font-size:.875rem; font-weight:500;">
            {{ session('error') }}
        </div>
    @endif

    {{-- Table --}}
    <div style="background:var(--color-paper); border:1px solid var(--color-line); border-radius:var(--radius-lg); overflow:hidden;">
        <table style="width:100%; border-collapse:collapse; font-size:.875rem;">
            <thead>
                <tr style="background:var(--color-soft); border-bottom:1px solid var(--color-line);">
                    <th style="padding:.625rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted);">Mena</th>
                    <th style="padding:.625rem 1rem; text-align:right; font-weight:600; color:var(--color-ink-muted); white-space:nowrap;">Kurz k EUR</th>
                    <th style="padding:.625rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted);">Dátum</th>
                    <th style="padding:.625rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted);">Zdroj</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rates as $rate)
                    <tr style="border-bottom:1px solid var(--color-line);">
                        <td style="padding:.75rem 1rem; font-weight:600; color:var(--color-ink);">{{ $rate->currency }}</td>
                        <td style="padding:.75rem 1rem; text-align:right; font-family:monospace; color:var(--color-ink);">{{ number_format($rate->rate, 6) }}</td>
                        <td style="padding:.75rem 1rem; color:var(--color-ink-muted); white-space:nowrap;">{{ $rate->rate_date instanceof \Carbon\Carbon ? $rate->rate_date->format('d.m.Y') : $rate->rate_date }}</td>
                        <td style="padding:.75rem 1rem;">
                            @if($rate->source === 'ecb_auto')
                                <span style="display:inline-block; padding:.125rem .5rem; border-radius:var(--radius); font-size:.75rem; font-weight:600; background:var(--color-info-bg); color:var(--color-info-ink);">ecb_auto</span>
                            @elseif($rate->source === 'manual_admin')
                                <span style="display:inline-block; padding:.125rem .5rem; border-radius:var(--radius); font-size:.75rem; font-weight:600; background:var(--color-warn-bg); color:var(--color-warn-ink);">manual_admin</span>
                            @else
                                <span style="display:inline-block; padding:.125rem .5rem; border-radius:var(--radius); font-size:.75rem; font-weight:600; background:var(--color-soft); color:var(--color-ink-muted);">{{ $rate->source }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding:2.5rem 1rem; text-align:center; color:var(--color-ink-muted);">
                            Žiadne kurzy nie sú k dispozícii.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
