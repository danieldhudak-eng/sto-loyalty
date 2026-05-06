<div>
<style>
.ip-page { font-family: var(--font-body); color: var(--color-ink); padding-bottom: 6rem; }

/* Breadcrumb */
.ip-breadcrumb { display: flex; align-items: center; gap: .4rem; font-size: .85rem; color: var(--color-ink-muted); margin-bottom: 1.25rem; }
.ip-breadcrumb a { color: var(--color-ink-muted); text-decoration: none; }
.ip-breadcrumb a:hover { color: var(--color-brand); }
.ip-breadcrumb-sep { color: var(--color-line); }

/* Page head */
.ip-head { margin-bottom: 1.5rem; }
.ip-title { font-size: 1.4rem; font-weight: 700; color: var(--color-ink); margin: 0 0 .25rem; }
.ip-subtitle { font-size: .875rem; color: var(--color-ink-muted); }

/* Flash */
.ip-flash { display: flex; align-items: flex-start; gap: .6rem; padding: .85rem 1rem; border-radius: var(--radius); margin-bottom: 1.25rem; font-size: .9rem; }
.ip-flash--success { background: var(--color-success-bg); color: var(--color-success); border: 1px solid var(--color-success); }

/* Already-committed callout */
.ip-committed-callout { background: var(--color-success-bg); border: 1px solid var(--color-success); border-radius: var(--radius-lg); padding: 1rem 1.25rem; margin-bottom: 1.5rem; color: var(--color-success); font-size: .9rem; }
.ip-committed-callout strong { display: block; margin-bottom: .2rem; font-size: .95rem; }

/* Summary hero */
.ip-hero { background: var(--color-warn-bg); border: 1px solid var(--color-warn-line); border-radius: var(--radius-lg); padding: 1.25rem 1.5rem; display: flex; gap: 2.5rem; flex-wrap: wrap; margin-bottom: 1.5rem; }
.ip-stat { display: flex; flex-direction: column; gap: .15rem; }
.ip-stat-label { font-size: .75rem; text-transform: uppercase; letter-spacing: .05em; font-weight: 600; color: var(--color-warn-ink); opacity: .75; }
.ip-stat-value { font-size: 1.6rem; font-weight: 700; color: var(--color-warn-ink); line-height: 1.1; }
.ip-stat-sub { font-size: .8rem; color: var(--color-warn-ink); opacity: .7; }

/* Info callout */
.ip-info-callout { background: var(--color-info-bg); border-radius: var(--radius-lg); padding: .9rem 1.1rem; margin-bottom: 1.5rem; color: var(--color-info-ink); font-size: .875rem; display: flex; gap: .6rem; align-items: flex-start; }
.ip-info-callout svg { flex-shrink: 0; margin-top: .05rem; }

/* Table */
.ip-table-wrap { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); overflow: hidden; }
table.ip-table { width: 100%; border-collapse: collapse; font-size: .875rem; }
.ip-table thead { background: var(--color-soft); }
.ip-table th { padding: .65rem 1rem; text-align: left; font-weight: 600; color: var(--color-ink-muted); font-size: .78rem; text-transform: uppercase; letter-spacing: .04em; white-space: nowrap; }
.ip-table th.right, .ip-table td.right { text-align: right; }
.ip-table td { padding: .7rem 1rem; border-top: 1px solid var(--color-line); vertical-align: middle; }
.ip-table tr:hover td { background: var(--color-soft); }
.ip-table .muted { color: var(--color-ink-muted); font-size: .8rem; }

.badge-storno { background: var(--color-alert-bg); color: var(--color-alert); padding: .15rem .45rem; border-radius: 99px; font-size: .72rem; font-weight: 600; }
.badge-ok     { background: var(--color-success-bg); color: var(--color-success); padding: .15rem .45rem; border-radius: 99px; font-size: .72rem; font-weight: 600; }

/* Sticky commit bar */
.ip-commit-bar {
    position: fixed; bottom: 0; left: 0; right: 0; z-index: 200;
    background: var(--color-paper); border-top: 1px solid var(--color-line);
    padding: .9rem 2rem;
    display: flex; align-items: center; justify-content: space-between; gap: 1rem;
    box-shadow: 0 -2px 12px rgba(0,0,0,.07);
}
.ip-bar-summary { font-size: .9rem; color: var(--color-ink-muted); }
.ip-bar-summary strong { color: var(--color-ink); }
.ip-bar-actions { display: flex; align-items: center; gap: .75rem; }
.ip-btn-back {
    background: transparent; color: var(--color-ink-muted);
    border: 1px solid var(--color-line); border-radius: var(--radius);
    padding: .55rem 1.1rem; font-size: .9rem; font-weight: 500;
    text-decoration: none; cursor: pointer;
    transition: border-color .15s;
}
.ip-btn-back:hover { border-color: var(--color-ink-muted); color: var(--color-ink); }
.ip-btn-commit {
    background: var(--color-warn-ink, #d97706); color: #fff;
    border: none; border-radius: var(--radius);
    padding: .55rem 1.3rem; font-size: .9rem; font-weight: 700;
    cursor: pointer; transition: opacity .15s;
}
.ip-btn-commit:hover:not(:disabled) { opacity: .88; }
.ip-btn-commit:disabled { opacity: .45; cursor: not-allowed; }
</style>

<div class="ip-page">

    {{-- Flash --}}
    @if (session()->has('success'))
        <div class="ip-flash ip-flash--success">&#10003; {{ session('success') }}</div>
    @endif

    {{-- Breadcrumb --}}
    <nav class="ip-breadcrumb">
        <a href="{{ route('admin.imports.index') }}">Importy</a>
        <span class="ip-breadcrumb-sep">›</span>
        <span>{{ $import->original_filename ?? $import->filename }}</span>
    </nav>

    {{-- Page head --}}
    <div class="ip-head">
        <h1 class="ip-title">Náhľad importu: {{ $import->original_filename ?? $import->filename }}</h1>
        @if ($import->uploadedBy)
            <p class="ip-subtitle">Nahral: {{ $import->uploadedBy->name }} &middot; {{ $import->created_at->format('d.m.Y H:i') }}</p>
        @endif
    </div>

    {{-- Already committed callout --}}
    @if ($import->status === 'committed')
        <div class="ip-committed-callout">
            <strong>&#10003; Import bol potvrdený</strong>
            Body boli pripísané zákazníkom. Tento import je uzavretý.
        </div>
    @endif

    {{-- Summary hero --}}
    <div class="ip-hero">
        <div class="ip-stat">
            <span class="ip-stat-label">Riadkov</span>
            <span class="ip-stat-value">{{ number_format($import->row_count ?? $entries->count()) }}</span>
        </div>
        <div class="ip-stat">
            <span class="ip-stat-label">Zákazníkov</span>
            <span class="ip-stat-value">{{ number_format($import->customer_count ?? $entries->unique('sap_id')->count()) }}</span>
        </div>
        <div class="ip-stat">
            <span class="ip-stat-label">Obdobie</span>
            <span class="ip-stat-value" style="font-size:1.2rem;">{{ $import->period ?? '—' }}</span>
        </div>
        @if ($import->sales_org)
            <div class="ip-stat">
                <span class="ip-stat-label">Organizácia</span>
                <span class="ip-stat-value" style="font-size:1.2rem;">{{ $import->sales_org }}</span>
            </div>
        @endif
    </div>

    {{-- Info callout --}}
    <div class="ip-info-callout">
        <svg width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
        <span>
            Po potvrdení importu sa na základe predajných dát vypočítajú vernostné body a pripíšu sa zákazníckym účtom.
            Akcia je nevratná — pred potvrdením skontrolujte záznamy nižšie.
        </span>
    </div>

    {{-- Entries table --}}
    <div class="ip-table-wrap">
        <table class="ip-table">
            <thead>
                <tr>
                    <th>SAP ID</th>
                    <th>Firma</th>
                    <th>Org</th>
                    <th class="right">Suma (brutto)</th>
                    <th>Storno?</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($entries as $entry)
                    <tr>
                        <td class="muted">{{ $entry->sap_id }}</td>
                        <td style="font-weight:500;">{{ $entry->company_name }}</td>
                        <td class="muted">{{ $entry->org_unit ?? '—' }}</td>
                        <td class="right" style="font-variant-numeric:tabular-nums;">
                            {{ number_format($entry->gross_amount, 2, ',', ' ') }}&nbsp;€
                        </td>
                        <td>
                            @if ($entry->is_storno ?? false)
                                <span class="badge-storno">Storno</span>
                            @else
                                <span class="badge-ok">OK</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:2.5rem 1rem; color:var(--color-ink-muted);">
                            Žiadne záznamy v tomto importe.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- Sticky commit bar --}}
<div class="ip-commit-bar">
    <p class="ip-bar-summary">
        Potvrdením sa pripíšu body
        <strong>{{ number_format($import->customer_count ?? 0) }} zákazníkom</strong>
        za obdobie <strong>{{ $import->period ?? '—' }}</strong>.
    </p>
    <div class="ip-bar-actions">
        <a href="{{ route('admin.imports.index') }}" class="ip-btn-back">Zamietnuť</a>

        @if ($import->status === 'committed')
            <button class="ip-btn-commit" disabled>Už potvrdené</button>
        @else
            <form method="POST" action="{{ route('admin.imports.commit', $import) }}" style="display:contents">
                @csrf
                <button type="submit" class="ip-btn-commit"
                    onclick="return confirm('Naozaj chcete potvrdiť tento import? Akcia je nevratná.')">
                    Potvrdiť import
                </button>
            </form>
        @endif
    </div>
</div>

</div>
