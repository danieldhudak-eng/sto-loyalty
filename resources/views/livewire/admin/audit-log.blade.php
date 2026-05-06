<div>
    {{-- Page head --}}
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem;">
        <h1 style="font-size:1.5rem; font-weight:700; color:var(--color-ink); margin:0;">Audit log</h1>
    </div>

    {{-- Search --}}
    <div style="margin-bottom:1rem;">
        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="Hľadať udalosť…"
            style="width:100%; max-width:380px; box-sizing:border-box; padding:.5rem .75rem; border:1px solid var(--color-line); border-radius:var(--radius); font-size:.875rem; color:var(--color-ink); background:var(--color-paper);"
        >
    </div>

    {{-- Table --}}
    <div style="background:var(--color-paper); border:1px solid var(--color-line); border-radius:var(--radius-lg); overflow:hidden;">
        <table style="width:100%; border-collapse:collapse; font-size:.875rem;">
            <thead>
                <tr style="background:var(--color-soft); border-bottom:1px solid var(--color-line);">
                    <th style="padding:.625rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted); white-space:nowrap;">Čas</th>
                    <th style="padding:.625rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted);">Udalosť</th>
                    <th style="padding:.625rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted);">Subjekt</th>
                    <th style="padding:.625rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted);">Vyvolal</th>
                    <th style="padding:.625rem 1rem; text-align:left; font-weight:600; color:var(--color-ink-muted);">Vlastnosti</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $activity)
                    <tr style="border-bottom:1px solid var(--color-line);">
                        <td style="padding:.75rem 1rem; white-space:nowrap; color:var(--color-ink-muted);">
                            {{ $activity->created_at->format('d.m.Y H:i:s') }}
                        </td>
                        <td style="padding:.75rem 1rem; font-weight:500; color:var(--color-ink);">
                            {{ $activity->description }}
                        </td>
                        <td style="padding:.75rem 1rem; color:var(--color-ink-muted);">
                            @if($activity->subject)
                                <span style="font-family:monospace; font-size:.8125rem;">
                                    {{ class_basename($activity->subject_type) }}
                                    <span style="color:var(--color-ink-muted);">#{{ $activity->subject_id }}</span>
                                </span>
                            @else
                                <span style="color:var(--color-ink-muted);">—</span>
                            @endif
                        </td>
                        <td style="padding:.75rem 1rem; color:var(--color-ink-muted);">
                            @if($activity->causer)
                                {{ $activity->causer->email ?? $activity->causer->name ?? ('ID '.$activity->causer_id) }}
                            @else
                                <span style="font-style:italic; color:var(--color-ink-muted);">System</span>
                            @endif
                        </td>
                        <td style="padding:.75rem 1rem; max-width:280px; overflow:hidden;">
                            @if($activity->properties && $activity->properties->isNotEmpty())
                                <span
                                    style="font-family:monospace; font-size:.75rem; color:var(--color-ink-muted); display:block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"
                                    title="{{ json_encode($activity->properties, JSON_UNESCAPED_UNICODE) }}"
                                >{{ json_encode($activity->properties, JSON_UNESCAPED_UNICODE) }}</span>
                            @else
                                <span style="color:var(--color-ink-muted);">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:2.5rem 1rem; text-align:center; color:var(--color-ink-muted);">
                            Žiadne záznamy nenájdené.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($activities->hasPages())
        <div style="margin-top:1rem;">
            {{ $activities->links() }}
        </div>
    @endif
</div>
