<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin' }} — Sto Loyalty</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
    /* Shared admin styles */
    .a-page-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; gap: 12px; }
    .a-title { font-size: 24px; font-weight: 800; letter-spacing: -0.02em; }
    .a-lede { color: var(--color-ink-muted); font-size: 14px; margin-top: 2px; }
    .a-btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: var(--radius); font-weight: 600; font-size: 13px; cursor: pointer; font-family: inherit; text-decoration: none; transition: all .15s; border: none; }
    .a-btn-primary { background: var(--color-brand); color: var(--color-ink); }
    .a-btn-primary:hover { background: var(--color-brand-dark); }
    .a-btn-secondary { background: var(--color-paper); color: var(--color-ink); border: 1px solid var(--color-line); }
    .a-btn-secondary:hover { border-color: var(--color-ink); }
    .a-btn-danger { background: var(--color-paper); color: var(--color-alert); border: 1px solid var(--color-alert-bg); }
    .a-btn-danger:hover { background: var(--color-alert-bg); }
    .a-btn-success { background: var(--color-success); color: white; border: none; }
    .a-tiles { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 24px; }
    .a-tile { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius); padding: 14px 16px; }
    .a-tile-label { font-size: 11px; color: var(--color-ink-muted); text-transform: uppercase; letter-spacing: 0.04em; font-weight: 600; margin-bottom: 6px; }
    .a-tile-val { font-size: 22px; font-weight: 800; letter-spacing: -0.02em; line-height: 1; }
    .a-tile-meta { font-size: 11px; color: var(--color-ink-muted); margin-top: 4px; }
    .a-tile.warn { background: var(--color-warn-bg); border-color: var(--color-warn-line); }
    .a-tile.warn .a-tile-label, .a-tile.warn .a-tile-meta { color: var(--color-warn-ink); }
    .a-filter-bar { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius); padding: 12px 16px; display: flex; gap: 12px; align-items: center; margin-bottom: 16px; flex-wrap: wrap; }
    .a-search { flex: 1 1 240px; display: flex; align-items: center; gap: 8px; padding: 8px 12px; border: 1px solid var(--color-line); border-radius: var(--radius); background: var(--color-paper); }
    .a-search:focus-within { border-color: var(--color-ink); }
    .a-search input { border: none; outline: none; flex: 1; font-size: 13px; font-family: inherit; background: transparent; color: var(--color-ink); }
    .a-select { padding: 8px 12px; border: 1px solid var(--color-line); border-radius: var(--radius); font-size: 13px; font-family: inherit; background: var(--color-paper); cursor: pointer; color: var(--color-ink); }
    .a-table-card { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); overflow: hidden; }
    .a-table { width: 100%; border-collapse: collapse; }
    .a-table thead tr { background: var(--color-soft); border-bottom: 1px solid var(--color-line); }
    .a-table th { padding: 10px 14px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: var(--color-ink-muted); }
    .a-table th.right { text-align: right; }
    .a-table tbody tr { border-bottom: 1px solid var(--color-line); transition: background .1s; }
    .a-table tbody tr:last-child { border-bottom: none; }
    .a-table tbody tr:hover { background: var(--color-soft); cursor: pointer; }
    .a-table td { padding: 12px 14px; font-size: 13.5px; vertical-align: middle; }
    .a-table td.mono { font-family: ui-monospace, monospace; font-size: 12px; color: var(--color-ink-muted); }
    .a-table td.right { text-align: right; }
    .a-table td.actions { text-align: right; white-space: nowrap; }
    .a-table .strong-line { font-weight: 600; }
    .a-table .meta-line { font-size: 11px; color: var(--color-ink-muted); font-family: ui-monospace, monospace; }
    .a-badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; letter-spacing: 0.02em; white-space: nowrap; }
    .a-badge-pending { background: var(--color-warn-bg); color: var(--color-warn-ink); }
    .a-badge-accepted, .a-badge-active, .a-badge-committed, .a-badge-delivered { background: var(--color-success-bg); color: var(--color-success); }
    .a-badge-declined, .a-badge-reverted { background: var(--color-alert-bg); color: var(--color-alert); }
    .a-badge-on-hold, .a-badge-previewed, .a-badge-downloaded, .a-badge-pending-invite { background: var(--color-info-bg); color: var(--color-info-ink); }
    .a-badge-physical { background: var(--color-soft); color: var(--color-ink); }
    .a-badge-digital { background: var(--color-info-bg); color: var(--color-info-ink); }
    .a-pagination { padding: 12px 16px; border-top: 1px solid var(--color-line); font-size: 13px; color: var(--color-ink-muted); }
    .a-card { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); margin-bottom: 16px; }
    .a-card-head { padding: 14px 20px; border-bottom: 1px solid var(--color-line); font-weight: 700; font-size: 14px; display: flex; align-items: center; justify-content: space-between; }
    .a-card-body { padding: 20px; }
    .a-form-group { margin-bottom: 18px; }
    .a-form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--color-ink); }
    .a-input { width: 100%; padding: 10px 12px; border: 1px solid var(--color-line); border-radius: var(--radius); font-size: 14px; font-family: inherit; color: var(--color-ink); background: var(--color-paper); }
    .a-input:focus { outline: none; border-color: var(--color-ink); }
    .a-textarea { width: 100%; min-height: 80px; padding: 10px 12px; border: 1px solid var(--color-line); border-radius: var(--radius); font-size: 14px; font-family: inherit; color: var(--color-ink); background: var(--color-paper); resize: vertical; }
    .a-textarea:focus { outline: none; border-color: var(--color-ink); }
    .a-form-error { color: var(--color-alert); font-size: 12px; margin-top: 4px; }
    .a-flash-success { background: var(--color-success-bg); color: var(--color-success); border: 1px solid var(--color-success); border-radius: var(--radius); padding: 12px 16px; margin-bottom: 16px; font-size: 14px; font-weight: 500; }
    .a-flash-error { background: var(--color-alert-bg); color: var(--color-alert); border: 1px solid var(--color-alert); border-radius: var(--radius); padding: 12px 16px; margin-bottom: 16px; font-size: 14px; font-weight: 500; }
    .a-callout { padding: 14px 18px; border-radius: var(--radius); margin-bottom: 16px; display: flex; align-items: flex-start; gap: 12px; font-size: 13px; line-height: 1.55; }
    .a-callout.warn { background: var(--color-warn-bg); color: var(--color-warn-ink); border-left: 3px solid var(--color-warn-line); }
    .a-callout.info { background: var(--color-info-bg); color: var(--color-info-ink); border-left: 3px solid var(--color-info-ink); }
    .a-callout.success { background: var(--color-success-bg); color: var(--color-success); border-left: 3px solid var(--color-success); }
    .a-breadcrumb { display: flex; gap: 8px; align-items: center; font-size: 13px; color: var(--color-ink-muted); margin-bottom: 16px; }
    .a-breadcrumb a { color: var(--color-ink-muted); text-decoration: none; }
    .a-breadcrumb a:hover { color: var(--color-ink); }
    .a-two-col { display: grid; grid-template-columns: 1fr 320px; gap: 24px; align-items: start; }
    .a-spec-table { width: 100%; font-size: 13px; }
    .a-spec-table td { padding: 8px 0; border-bottom: 1px solid var(--color-line); }
    .a-spec-table tr:last-child td { border-bottom: none; }
    .a-spec-table td:first-child { color: var(--color-ink-muted); width: 40%; }
    .a-spec-table td:last-child { font-weight: 500; }
    .a-status-tabs { display: flex; gap: 4px; padding: 4px; background: var(--color-soft); border-radius: var(--radius); margin-bottom: 16px; flex-wrap: wrap; }
    .a-status-tab { padding: 6px 12px; border-radius: 3px; font-size: 13px; font-weight: 500; cursor: pointer; border: none; background: transparent; font-family: inherit; transition: all .15s; display: inline-flex; align-items: center; gap: 6px; }
    .a-status-tab:hover { background: rgba(0,0,0,0.04); }
    .a-status-tab.active { background: var(--color-paper); box-shadow: 0 1px 2px rgba(0,0,0,.08); }
    .a-status-tab .cnt { display: inline-block; padding: 1px 6px; background: rgba(0,0,0,0.06); border-radius: 999px; font-size: 11px; font-weight: 700; }
    </style>
    @livewireStyles
</head>
<body style="background: var(--color-soft); font-family: var(--font-body); color: var(--color-ink); min-height: 100vh; display: flex;">

{{-- Dark sidebar --}}
<aside style="width: 240px; min-height: 100vh; background: var(--color-sidebar-bg); display: flex; flex-direction: column; position: fixed; top: 0; left: 0; bottom: 0; z-index: 50;">
    <div style="padding: 1.5rem 1.25rem; border-bottom: 1px solid rgba(255,255,255,0.08);">
        <a href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('logo-sk.svg') }}" alt="Sto" style="height: 28px; filter: brightness(0) invert(1);">
        </a>
        <p style="color: rgba(255,255,255,0.4); font-size: 0.7rem; margin-top: 0.35rem; letter-spacing: 0.05em; text-transform: uppercase;">Admin</p>
    </div>

    <nav style="flex: 1; padding: 1rem 0;">
        @php
            $navItems = [
                ['route' => 'admin.dashboard', 'label' => __('admin.nav.dashboard'), 'match' => 'admin.dashboard'],
                ['route' => 'admin.imports.index', 'label' => __('admin.nav.imports'), 'match' => 'admin.imports.*'],
                ['route' => 'admin.orders.index', 'label' => __('admin.nav.orders'), 'match' => 'admin.orders.*'],
                ['route' => 'admin.customers.index', 'label' => __('admin.nav.customers'), 'match' => 'admin.customers.*'],
                ['route' => 'admin.bonuses.index', 'label' => __('admin.nav.bonuses'), 'match' => 'admin.bonuses.*'],
                ['route' => 'admin.fx.index', 'label' => __('admin.nav.fx_rates'), 'match' => 'admin.fx.*'],
                ['route' => 'admin.audit.index', 'label' => __('admin.nav.audit'), 'match' => 'admin.audit.*'],
            ];
        @endphp

        @foreach($navItems as $item)
            @php $active = request()->routeIs($item['match']); @endphp
            <a href="{{ route($item['route']) }}"
               style="display: block; padding: 0.65rem 1.25rem; font-size: 0.875rem; text-decoration: none;
                      color: {{ $active ? 'var(--color-brand)' : 'rgba(255,255,255,0.65)' }};
                      background: {{ $active ? 'rgba(255,215,0,0.08)' : 'transparent' }};
                      border-left: 3px solid {{ $active ? 'var(--color-brand)' : 'transparent' }};
                      font-weight: {{ $active ? '600' : '400' }};">
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div style="padding: 1rem 1.25rem; border-top: 1px solid rgba(255,255,255,0.08);">
        <p style="color: rgba(255,255,255,0.4); font-size: 0.75rem; margin-bottom: 0.5rem;">
            {{ auth()->user()->email }}
        </p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" style="background: none; border: none; color: rgba(255,255,255,0.4); font-size: 0.75rem; cursor: pointer; padding: 0;">
                {{ __('nav.logout') }}
            </button>
        </form>
    </div>
</aside>

{{-- Main content --}}
<div style="margin-left: 240px; flex: 1; min-height: 100vh;">
    <main style="padding: 2rem 2.5rem;">
        @hasSection('content')
            @yield('content')
        @else
            {{ $slot }}
        @endif
    </main>
</div>

@livewireScripts
</body>
</html>
