<style>
.il-page { font-family: var(--font-body); color: var(--color-ink); }
.il-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; }
.il-title { font-size: 1.5rem; font-weight: 700; color: var(--color-ink); margin: 0; }
.il-upload-btn {
    display: inline-flex; align-items: center; gap: .45rem;
    background: var(--color-brand); color: #fff;
    padding: .55rem 1.1rem; border-radius: var(--radius); border: none;
    font-size: .9rem; font-weight: 600; cursor: pointer; text-decoration: none;
    transition: opacity .15s;
}
.il-upload-btn:hover { opacity: .88; }
.il-upload-form { display: flex; align-items: center; gap: .6rem; }
.il-file-input {
    font-size: .85rem; color: var(--color-ink-muted);
    border: 1px solid var(--color-line); border-radius: var(--radius);
    padding: .35rem .6rem; background: var(--color-paper);
}

/* Flash & alerts */
.il-flash { display: flex; align-items: flex-start; gap: .6rem; padding: .85rem 1rem; border-radius: var(--radius); margin-bottom: 1.25rem; font-size: .9rem; }
.il-flash--success { background: var(--color-success-bg); color: var(--color-success); border: 1px solid var(--color-success); }
.il-flash--error   { background: var(--color-alert-bg);   color: var(--color-alert);   border: 1px solid var(--color-alert); }
.il-flash--warn    { background: var(--color-warn-bg);    color: var(--color-warn-ink); border: 1px solid var(--color-warn-line); }

.il-warn-callout { background: var(--color-warn-bg); border: 1px solid var(--color-warn-line); border-radius: var(--radius-lg); padding: 1rem 1.25rem; margin-bottom: 1.5rem; }
.il-warn-callout h3 { margin: 0 0 .4rem; font-size: 1rem; color: var(--color-warn-ink); }
.il-warn-callout p  { margin: 0 0 .75rem; font-size: .875rem; color: var(--color-warn-ink); }
.il-warn-actions { display: flex; gap: .6rem; flex-wrap: wrap; }
.il-btn-warn {
    background: var(--color-warn-ink); color: #fff;
    border: none; border-radius: var(--radius); padding: .45rem .9rem;
    font-size: .875rem; font-weight: 600; cursor: pointer;
}
.il-btn-dismiss {
    background: transparent; color: var(--color-warn-ink);
    border: 1px solid var(--color-warn-line); border-radius: var(--radius); padding: .45rem .9rem;
    font-size: .875rem; cursor: pointer;
}

/* Table */
.il-table-wrap { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); overflow: hidden; }
table.il-table { width: 100%; border-collapse: collapse; font-size: .875rem; }
.il-table thead { background: var(--color-soft); }
.il-table th { padding: .65rem 1rem; text-align: left; font-weight: 600; color: var(--color-ink-muted); font-size: .78rem; text-transform: uppercase; letter-spacing: .04em; white-space: nowrap; }
.il-table th.right, .il-table td.right { text-align: right; }
.il-table td { padding: .75rem 1rem; border-top: 1px solid var(--color-line); vertical-align: middle; color: var(--color-ink); }
.il-table tr:hover td { background: var(--color-soft); }
.il-table .muted { color: var(--color-ink-muted); font-size: .8rem; }

/* Badges */
.badge { display: inline-block; padding: .2rem .55rem; border-radius: 99px; font-size: .75rem; font-weight: 600; white-space: nowrap; }
.badge--blue    { background: var(--color-info-bg);    color: var(--color-info-ink); }
.badge--green   { background: var(--color-success-bg); color: var(--color-success); }
.badge--red     { background: var(--color-alert-bg);   color: var(--color-alert); }

/* Actions */
.il-actions { display: flex; align-items: center; gap: .5rem; white-space: nowrap; }
.il-link { color: var(--color-brand); text-decoration: none; font-weight: 500; font-size: .85rem; }
.il-link:hover { text-decoration: underline; }

/* Pagination */
.il-pagination { margin-top: 1.25rem; }
</style>

<div class="il-page">

    {{-- Flash messages --}}
    @if (session()->has('success'))
        <div class="il-flash il-flash--success">&#10003; {{ session('success') }}</div>
    @endif
    @if ($errors->has('file'))
        <div class="il-flash il-flash--error">{{ $errors->first('file') }}</div>
    @endif

    {{-- Page head --}}
    <div class="il-head">
        <h1 class="il-title">Importy SAP</h1>

        <form method="POST" action="{{ route('admin.imports.upload') }}" enctype="multipart/form-data" class="il-upload-form">
            @csrf
            <input type="file" name="file" accept=".csv,.xlsx,.xls" class="il-file-input" required>
            <button type="submit" class="il-upload-btn">
                <svg width="15" height="15" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a1 1 0 01.707.293l4 4a1 1 0 01-1.414 1.414L11 5.414V14a1 1 0 11-2 0V5.414L6.707 7.707A1 1 0 015.293 6.293l4-4A1 1 0 0110 2zM3 16a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"/></svg>
                Nahrať súbor
            </button>
        </form>
    </div>

    {{-- Duplicate warning callout --}}
    @if ($duplicateImportId)
        <div class="il-warn-callout">
            <h3>&#9888; Duplicitný import</h3>
            <p>
                Súbor <strong>{{ $uploadFilename }}</strong> bol pravdepodobne už importovaný
                (zhoda hasha s importom #{{ $duplicateImportId }}).
                Chcete ho napriek tomu nahrať?
            </p>
            <div class="il-warn-actions">
                <form method="POST" action="{{ route('admin.imports.upload') }}" enctype="multipart/form-data" style="display:contents">
                    @csrf
                    <input type="hidden" name="confirm_duplicate" value="1">
                    <input type="hidden" name="upload_hash" value="{{ $uploadHash }}">
                    <button type="submit" class="il-btn-warn">Nahrať aj tak</button>
                </form>
                <button type="button" class="il-btn-dismiss" onclick="this.closest('.il-warn-callout').remove()">Zrušiť</button>
            </div>
        </div>
    @endif

    {{-- Imports table --}}
    <div class="il-table-wrap">
        <table class="il-table">
            <thead>
                <tr>
                    <th>Súbor</th>
                    <th>Obdobie</th>
                    <th>Org</th>
                    <th>Stav</th>
                    <th class="right">Riadkov</th>
                    <th class="right">Zákazníkov</th>
                    <th class="right">Bodov</th>
                    <th>Nahral</th>
                    <th>Dátum</th>
                    <th>Akcie</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($imports as $import)
                    <tr>
                        <td>
                            <span style="font-weight:500;">{{ $import->original_filename ?? $import->filename }}</span>
                        </td>
                        <td>{{ $import->period ?? '—' }}</td>
                        <td>{{ $import->sales_org ?? '—' }}</td>
                        <td>
                            @php
                                $badgeClass = match($import->status) {
                                    'committed' => 'badge--green',
                                    'reverted'  => 'badge--red',
                                    default     => 'badge--blue',
                                };
                                $badgeLabel = match($import->status) {
                                    'committed' => 'Potvrdený',
                                    'reverted'  => 'Vrátený',
                                    'previewed' => 'Náhľad',
                                    default     => $import->status,
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                        </td>
                        <td class="right">{{ number_format($import->row_count ?? 0) }}</td>
                        <td class="right">{{ number_format($import->customer_count ?? 0) }}</td>
                        <td class="right">{{ number_format($import->total_points ?? 0) }}</td>
                        <td>
                            @if ($import->uploadedBy)
                                <span>{{ $import->uploadedBy->name }}</span>
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td class="muted">{{ $import->created_at->format('d.m.Y H:i') }}</td>
                        <td>
                            <div class="il-actions">
                                @if ($import->status === 'previewed')
                                    <a href="{{ route('admin.imports.preview', $import) }}" class="il-link">Náhľad →</a>
                                @elseif ($import->status === 'committed')
                                    <a href="{{ route('admin.imports.preview', $import) }}" class="il-link">Detail</a>
                                    <span class="muted">(potvrdený)</span>
                                @else
                                    <span class="muted">—</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align:center; padding:2.5rem 1rem; color:var(--color-ink-muted);">
                            Žiadne importy. Nahrajte prvý SAP súbor.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($imports->hasPages())
        <div class="il-pagination">
            {{ $imports->links() }}
        </div>
    @endif

</div>
