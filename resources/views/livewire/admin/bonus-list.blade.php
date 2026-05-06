<div>
    {{-- Page head --}}
    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:.75rem; margin-bottom:1.5rem;">
        <h1 style="font-size:1.5rem; font-weight:700; color:var(--color-ink); margin:0;">Bonusy</h1>
        <div style="display:flex; gap:.5rem;">
            <a
                href="{{ route('admin.bonuses.create') }}"
                style="display:inline-block; padding:.5rem 1.125rem; background:var(--color-brand); color:var(--color-brand-mustard); border-radius:var(--radius); font-size:.875rem; font-weight:600; text-decoration:none; white-space:nowrap;"
                onmouseover="this.style.background='var(--color-brand-dark)'"
                onmouseout="this.style.background='var(--color-brand)'"
            >+ Nový bonus</a>
        </div>
    </div>

    {{-- Search --}}
    <div style="margin-bottom:1rem;">
        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="Hľadať bonus…"
            style="width:100%; max-width:380px; box-sizing:border-box; padding:.5rem .75rem; border:1px solid var(--color-line); border-radius:var(--radius); font-size:.875rem; color:var(--color-ink); background:var(--color-paper);"
        >
    </div>

    {{-- Table --}}
    <div style="background:var(--color-paper); border:1px solid var(--color-line); border-radius:var(--radius-lg); overflow:hidden;">
        <table style="width:100%; border-collapse:collapse; font-size:.875rem;">
            <thead>
                <tr style="background:var(--color-soft); border-bottom:1px solid var(--color-line);">
                    <th style="padding:.625rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted);">Názov</th>
                    <th style="padding:.625rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted);">Kategória</th>
                    <th style="padding:.625rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted);">Typ</th>
                    <th style="padding:.625rem 1rem; text-align:right; font-weight:600; color:var(--color-ink-muted); white-space:nowrap;">Cena (bodov)</th>
                    <th style="padding:.625rem 1rem; text-align:right; font-weight:600; color:var(--color-ink-muted);">Sklad</th>
                    <th style="padding:.625rem 1rem; text-align:center; font-weight:600; color:var(--color-ink-muted);">Aktívny</th>
                    <th style="padding:.625rem 1rem; text-align:right; font-weight:600; color:var(--color-ink-muted);">Poradie</th>
                    <th style="padding:.625rem 1rem; text-align:right; font-weight:600; color:var(--color-ink-muted);">Akcie</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bonuses as $bonus)
                    <tr style="border-bottom:1px solid var(--color-line);">
                        <td style="padding:.75rem 1rem; font-weight:500; color:var(--color-ink);">{{ $bonus->name }}</td>
                        <td style="padding:.75rem 1rem; color:var(--color-ink-muted);">{{ $bonus->category?->name ?? '—' }}</td>
                        <td style="padding:.75rem 1rem;">
                            @if($bonus->type === 'physical')
                                <span style="display:inline-block; padding:.125rem .5rem; border-radius:var(--radius); font-size:.75rem; font-weight:600; background:var(--color-ink); color:var(--color-paper);">Fyzický</span>
                            @elseif($bonus->type === 'digital')
                                <span style="display:inline-block; padding:.125rem .5rem; border-radius:var(--radius); font-size:.75rem; font-weight:600; background:var(--color-info-bg); color:var(--color-info-ink);">Digitálny</span>
                            @else
                                <span style="display:inline-block; padding:.125rem .5rem; border-radius:var(--radius); font-size:.75rem; font-weight:600; background:var(--color-soft); color:var(--color-ink-muted);">{{ $bonus->type }}</span>
                            @endif
                        </td>
                        <td style="padding:.75rem 1rem; text-align:right; font-family:monospace; color:var(--color-ink);">{{ number_format($bonus->cost_points) }}</td>
                        <td style="padding:.75rem 1rem; text-align:right; font-family:monospace; color:var(--color-ink);">{{ $bonus->stock }}</td>
                        <td style="padding:.75rem 1rem; text-align:center;">
                            @if($bonus->is_active)
                                <span style="color:var(--color-success); font-size:1rem;" title="Aktívny">&#10003;</span>
                            @else
                                <span style="color:var(--color-alert); font-size:1rem;" title="Neaktívny">&#8211;</span>
                            @endif
                        </td>
                        <td style="padding:.75rem 1rem; text-align:right; color:var(--color-ink-muted);">{{ $bonus->sort_order }}</td>
                        <td style="padding:.75rem 1rem; text-align:right; white-space:nowrap;">
                            <a
                                href="{{ route('admin.bonuses.edit', $bonus) }}"
                                style="font-size:.8125rem; font-weight:600; color:var(--color-brand-mustard); text-decoration:none; margin-right:.75rem;"
                            >Upraviť</a>
                            <form
                                method="POST"
                                action="{{ route('admin.bonuses.destroy', $bonus) }}"
                                style="display:inline;"
                                onsubmit="return confirm('Naozaj chcete zmazať bonus „{{ addslashes($bonus->name) }}"?')"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    style="font-size:.8125rem; font-weight:600; color:var(--color-alert); background:none; border:none; cursor:pointer; padding:0;"
                                >Zmazať</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="padding:2.5rem 1rem; text-align:center; color:var(--color-ink-muted);">
                            Žiadne bonusy nenájdené.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
