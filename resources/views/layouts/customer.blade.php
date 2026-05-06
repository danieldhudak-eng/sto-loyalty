<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Sto Loyalty' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { width: 100%; }
        body { font-family: var(--font-body); color: var(--color-ink); background: var(--color-soft); -webkit-font-smoothing: antialiased; letter-spacing: -0.005em; min-height: 100vh; }

        /* HEADER */
        .c-header { display: flex; align-items: center; justify-content: space-between; padding: 18px 32px; border-bottom: 1px solid var(--color-line); background: var(--color-paper); position: sticky; top: 0; z-index: 50; }
        .c-header-left { display: flex; gap: 36px; align-items: center; }
        .c-logo svg { width: 120px; height: auto; display: block; }
        .c-nav { display: flex; gap: 32px; }
        .c-nav a { color: var(--color-ink); text-decoration: none; font-size: 14px; font-weight: 500; padding: 6px 0; border-bottom: 3px solid transparent; transition: border-color .15s; }
        .c-nav a.active { border-bottom-color: var(--color-brand); }
        .c-nav a:hover { border-bottom-color: var(--color-brand-dark); }
        .c-account { display: flex; gap: 14px; align-items: center; }
        .c-balance-pill { display: inline-flex; align-items: baseline; gap: 6px; padding: 8px 14px; background: var(--color-brand); color: var(--color-ink); border-radius: 999px; font-weight: 700; font-size: 14px; }
        .c-balance-pill .num { font-size: 16px; }
        .c-balance-pill .lbl { opacity: 0.7; font-weight: 600; font-size: 12px; }
        .c-user-chip { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--color-ink-muted); }
        .c-avatar { width: 32px; height: 32px; border-radius: 50%; background: var(--color-soft); color: var(--color-ink); display: grid; place-items: center; font-weight: 600; font-size: 12px; border: 1px solid var(--color-line); }

        /* PAGE WRAPPER */
        .c-page { max-width: 1280px; margin: 0 auto; padding: 32px; }
        .c-page-narrow { max-width: 980px; margin: 0 auto; padding: 32px; }

        /* FLASH */
        .flash-success { background: var(--color-success-bg); color: var(--color-success); border: 1px solid var(--color-success); border-radius: var(--radius); padding: 12px 16px; margin-bottom: 20px; font-size: 14px; font-weight: 500; }
        .flash-error { background: var(--color-alert-bg); color: var(--color-alert); border: 1px solid var(--color-alert); border-radius: var(--radius); padding: 12px 16px; margin-bottom: 20px; font-size: 14px; font-weight: 500; }

        /* BADGE */
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; letter-spacing: 0.02em; }
        .badge-pending  { background: var(--color-warn-bg); color: var(--color-warn-ink); }
        .badge-accepted { background: var(--color-success-bg); color: var(--color-success); }
        .badge-declined { background: var(--color-alert-bg); color: var(--color-alert); }
        .badge-on-hold  { background: var(--color-info-bg); color: var(--color-info-ink); }
        .badge-delivered { background: var(--color-success-bg); color: var(--color-success); }
        .badge-downloaded { background: var(--color-info-bg); color: var(--color-info-ink); }

        /* BUTTONS */
        .btn-primary    { display: inline-block; padding: 12px 24px; background: var(--color-brand); color: var(--color-ink); border: none; border-radius: var(--radius); font-weight: 700; font-size: 14px; cursor: pointer; transition: background .15s; font-family: inherit; text-decoration: none; text-align: center; }
        .btn-primary:hover { background: var(--color-brand-dark); }
        .btn-secondary  { display: inline-block; padding: 10px 20px; background: transparent; color: var(--color-ink); border: 1px solid var(--color-line); border-radius: var(--radius); font-weight: 600; font-size: 13px; cursor: pointer; font-family: inherit; text-decoration: none; transition: border-color .15s; }
        .btn-secondary:hover { border-color: var(--color-ink); }

        @media (max-width: 768px) {
            .c-header { padding: 14px 16px; }
            .c-header-left .c-nav { display: none; }
            .c-page, .c-page-narrow { padding: 20px 16px; }
        }
    </style>
</head>
<body>

<header class="c-header">
    <div class="c-header-left">
        <a href="{{ route('app.dashboard') }}" class="c-logo" aria-label="Sto Slovensko">
            <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 286.75 81">
                <g><path d="M91.195,23.358c-1.713-2.76-4.129-5.029-7.017-6.583c-2.936-1.585-6.203-2.406-9.55-2.406H50.062c-0.051,0-0.104-0.023-0.138-0.06c-0.037-0.031-0.055-0.079-0.055-0.124V1.08H49.66c-2.487,0-4.873,0.963-6.631,2.69c-1.764,1.725-2.752,4.06-2.752,6.502v3.913c0,0.045-0.019,0.093-0.051,0.124c-0.039,0.036-0.09,0.06-0.14,0.06H12.547c-4.029,0-7.851,2.102-9.869,5.522c-1.007,1.707-1.512,3.62-1.512,5.528c0,1.91,0.505,3.819,1.512,5.53c2.019,3.42,5.742,5.525,9.771,5.525l12.968-0.003c0.759,0,1.461,0.401,1.826,1.051c0.177,0.302,0.263,0.646,0.263,0.991c0,0.373-0.101,0.744-0.305,1.075c-0.386,0.597-1.059,0.967-1.784,0.967H1.359l0.051,0.252c1.105,5.109,5.71,8.759,11.039,8.759h12.968c4.029,0,7.753-2.104,9.768-5.523c1.008-1.712,1.516-3.62,1.516-5.529c0-1.908-0.508-3.817-1.516-5.525c-2.014-3.42-5.738-5.525-9.768-5.525H12.449c-0.763,0-1.459-0.401-1.825-1.047c-0.182-0.313-0.268-0.651-0.268-0.996c0-0.369,0.104-0.744,0.31-1.07c0.382-0.606,1.055-0.971,1.779-0.971c0.023,0,0.056,0,0.09,0.004h27.549c0.05,0,0.102,0.019,0.132,0.055c0.044,0.035,0.059,0.079,0.059,0.131v17.78c0,3.395,1.91,6.516,4.962,8.111c1.381,0.721,2.906,1.082,4.421,1.082c1.822,0,3.643-0.52,5.214-1.546c0.11-0.074,0.185-0.197,0.185-0.336v-8.026l-0.336,0.256c-0.543,0.419-1.202,0.641-1.87,0.641c-0.439,0-0.881-0.095-1.294-0.288c-1.033-0.487-1.691-1.51-1.691-2.628V23.567c0-0.052,0.015-0.096,0.055-0.127c0.035-0.04,0.087-0.059,0.138-0.059H58c-1.676,2.716-2.559,5.816-2.559,8.992c0.007,3.177,0.898,6.281,2.579,8.997c1.713,2.756,4.132,5.024,7.021,6.575c2.937,1.586,6.233,2.404,9.588,2.404c3.347,0,6.621-0.826,9.557-2.41c2.89-1.557,5.306-3.828,7.013-6.586c1.68-2.719,2.571-5.796,2.571-8.975C93.769,29.201,92.875,26.073,91.195,23.358 M79.279,40.032c-1.437,0.778-3.019,1.18-4.651,1.18c-1.63,0-3.244-0.401-4.682-1.18c-1.397-0.757-2.574-1.865-3.408-3.224c-0.815-1.318-1.243-2.838-1.247-4.393c0.004-1.554,0.432-3.072,1.247-4.396c0.833-1.353,2.01-2.461,3.408-3.218c1.438-0.78,3.051-1.18,4.682-1.18c1.632,0,3.214,0.399,4.651,1.18c1.395,0.757,2.572,1.865,3.408,3.224c0.814,1.318,1.244,2.837,1.248,4.391c-0.003,1.555-0.433,3.074-1.248,4.396C81.851,38.167,80.674,39.275,79.279,40.032z"/><rect x="111.256" y="14.4" fill="#FFD700" width="173.374" height="35.219"/></g>
            </svg>
        </a>

        <nav class="c-nav">
            <a href="{{ route('app.dashboard') }}" @class(['active' => request()->routeIs('app.dashboard')])>
                {{ __('nav.dashboard') }}
            </a>
            <a href="{{ route('app.catalog') }}" @class(['active' => request()->routeIs('app.catalog', 'app.bonus.show', 'app.checkout')])>
                {{ __('nav.catalog') }}
            </a>
            <a href="{{ route('app.orders') }}" @class(['active' => request()->routeIs('app.orders*')])>
                {{ __('nav.my_orders') }}
            </a>
            <a href="{{ route('app.profile') }}" @class(['active' => request()->routeIs('app.profile')])>
                Profil
            </a>
        </nav>
    </div>

    <div class="c-account">
        @auth
            @php $customer = auth()->user()->customer; @endphp
            @if($customer)
                <div class="c-balance-pill">
                    <span class="num">{{ number_format($customer->balance()) }}</span>
                    <span class="lbl">bodov</span>
                </div>
                <div class="c-user-chip">
                    <div class="c-avatar">{{ mb_substr($customer->company_name, 0, 2) }}</div>
                    <span>{{ $customer->company_name }}</span>
                </div>
            @endif
        @endauth

        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
            @csrf
            <button type="submit" style="background: none; border: none; color: var(--color-ink-muted); font-size: 13px; cursor: pointer; padding: 0; font-family: inherit;">
                {{ __('nav.logout') }}
            </button>
        </form>
    </div>
</header>

@hasSection('content')
    @yield('content')
@else
    {{ $slot }}
@endif

@livewireScripts
</body>
</html>
