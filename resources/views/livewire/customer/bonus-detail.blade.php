<div>
<style>
    /* ── Shared ──────────────────────────────────────────────────── */
    .bd-page { max-width: 1280px; margin: 0 auto; padding: 24px 32px 64px; }
    .bd-breadcrumb { display: flex; gap: 8px; align-items: center; font-size: 13px; color: var(--color-ink-muted); margin-bottom: 24px; }
    .bd-breadcrumb a { color: var(--color-ink-muted); text-decoration: none; }
    .bd-breadcrumb a:hover { color: var(--color-ink); }
    .bd-breadcrumb .sep { opacity: 0.5; }
    .bd-breadcrumb .current { color: var(--color-ink); font-weight: 500; }
    @media (max-width: 900px) { .bd-page { padding: 16px 16px 48px; } }

    /* ── Physical product layout ─────────────────────────────────── */
    .bd-product { display: grid; grid-template-columns: 1.2fr 1fr; gap: 48px; }
    @media (max-width: 900px) { .bd-product { grid-template-columns: 1fr; gap: 24px; } }
    .bd-gallery-main { aspect-ratio: 4/3; background: linear-gradient(135deg, #ECECE9 0%, #D4D4D0 100%); border-radius: var(--radius-lg); display: grid; place-items: center; overflow: hidden; position: relative; }
    .bd-gallery-main img { width: 100%; height: 100%; object-fit: cover; }
    .bd-gallery-placeholder { width: 55%; height: 55%; opacity: 0.2; }
    .bd-tag-row { display: flex; gap: 8px; margin-bottom: 12px; }
    .bd-tag { display: inline-block; padding: 4px 10px; border-radius: 4px; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; }
    .bd-tag.cat { background: var(--color-soft); color: var(--color-ink); }
    .bd-tag.kind { background: var(--color-ink); color: white; }
    .bd-tag.kind.digital { background: #1B4FA0; }
    .bd-title { font-size: 36px; font-weight: 800; letter-spacing: -0.025em; line-height: 1.1; margin-bottom: 12px; }
    .bd-price-block { display: flex; align-items: baseline; gap: 12px; padding: 20px 24px; background: var(--color-brand-tint); border-radius: var(--radius-lg); margin-bottom: 24px; border-left: 4px solid var(--color-brand); flex-wrap: wrap; }
    .bd-price-num { font-size: 44px; font-weight: 800; letter-spacing: -0.025em; line-height: 1; }
    .bd-price-unit { font-size: 16px; font-weight: 600; color: var(--color-ink-muted); }
    .bd-price-meta { margin-left: auto; font-size: 13px; color: var(--color-ink-muted); }
    .bd-price-meta strong { color: var(--color-success); display: block; font-size: 14px; }
    .bd-desc { font-size: 15px; line-height: 1.6; color: var(--color-ink); margin-bottom: 24px; }
    .bd-size-block { margin-bottom: 24px; }
    .bd-size-label { font-size: 13px; font-weight: 600; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; }
    .bd-size-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; }
    .bd-size-btn { padding: 12px 8px; background: var(--color-paper); border: 1.5px solid var(--color-line); border-radius: var(--radius); font-weight: 600; font-size: 14px; cursor: pointer; transition: all .15s; font-family: inherit; color: var(--color-ink); text-align: center; }
    .bd-size-btn:hover { border-color: var(--color-ink); }
    .bd-size-btn.selected { border-color: var(--color-ink); background: var(--color-ink); color: white; }
    .bd-size-btn.out { color: #BBB; cursor: not-allowed; text-decoration: line-through; }
    .bd-size-btn.out:hover { border-color: var(--color-line); }
    .bd-cta-row { display: flex; gap: 12px; }
    .bd-btn-primary { flex: 1; padding: 16px 32px; background: var(--color-brand); color: var(--color-ink); border: none; border-radius: var(--radius); font-weight: 700; font-size: 15px; cursor: pointer; transition: background .15s; font-family: inherit; text-decoration: none; text-align: center; display: inline-block; }
    .bd-btn-primary:hover { background: var(--color-brand-dark); }
    .bd-btn-primary.disabled { background: var(--color-soft); color: var(--color-ink-muted); cursor: not-allowed; border: 1px solid var(--color-line); pointer-events: none; }
    .bd-info-blocks { margin-top: 32px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
    @media (max-width: 600px) { .bd-info-blocks { grid-template-columns: 1fr; } }
    .bd-info-block { padding: 16px; background: var(--color-soft); border-radius: var(--radius); }
    .bd-info-block strong { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; margin-bottom: 4px; }
    .bd-info-block p { font-size: 12px; color: var(--color-ink-muted); line-height: 1.4; }
    .bd-out-of-stock { margin-bottom: 16px; padding: 12px 16px; background: var(--color-alert-bg); color: var(--color-alert); border-radius: var(--radius); font-size: 13px; font-weight: 500; }

    /* ── Digital / masterclass layout ───────────────────────────── */
    .mc-cover { position: relative; aspect-ratio: 21/9; min-height: 260px; max-height: 420px; overflow: hidden; border-radius: var(--radius-lg); background: linear-gradient(135deg, #0f1318 0%, #1B4FA0 100%); display: flex; align-items: flex-end; margin-bottom: 32px; }
    .mc-cover img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: .5; }
    .mc-cover-overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,.88) 0%, rgba(0,0,0,.15) 70%, transparent 100%); }
    .mc-cover-content { position: relative; z-index: 2; padding: 36px 44px; }
    .mc-cover-tags { display: flex; gap: 8px; margin-bottom: 12px; }
    .mc-cover-tag { padding: 4px 10px; border-radius: 4px; font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
    .mc-cover-tag.cat { background: rgba(255,255,255,.15); color: rgba(255,255,255,.9); backdrop-filter: blur(4px); }
    .mc-cover-tag.digital { background: #1B4FA0; color: #fff; }
    .mc-title { font-size: 38px; font-weight: 900; letter-spacing: -.025em; color: #fff; line-height: 1.1; }
    @media (max-width: 768px) { .mc-cover-content { padding: 24px 20px; } .mc-title { font-size: 26px; } }
    .mc-body { display: grid; grid-template-columns: 1fr 360px; gap: 32px; align-items: start; }
    @media (max-width: 960px) { .mc-body { grid-template-columns: 1fr; } }
    .mc-section-title { font-size: 17px; font-weight: 700; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid var(--color-line); }
    .mc-desc { font-size: 15px; line-height: 1.7; color: var(--color-ink); margin-bottom: 28px; }
    .mc-includes { display: flex; flex-direction: column; gap: 10px; margin-bottom: 28px; }
    .mc-include { display: flex; align-items: flex-start; gap: 12px; padding: 14px 16px; background: var(--color-soft); border-radius: var(--radius); }
    .mc-include-icon { flex-shrink: 0; width: 36px; height: 36px; border-radius: 8px; background: var(--color-paper); border: 1px solid var(--color-line); display: grid; place-items: center; color: var(--color-ink); }
    .mc-include-text strong { display: block; font-size: 14px; font-weight: 600; margin-bottom: 2px; }
    .mc-include-text span { font-size: 12px; color: var(--color-ink-muted); }
    /* Sidebar */
    .mc-sidebar { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); padding: 28px; position: sticky; top: 32px; }
    .mc-sidebar-price { text-align: center; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--color-line); }
    .mc-sidebar-price-num { font-size: 48px; font-weight: 900; letter-spacing: -.025em; line-height: 1; }
    .mc-sidebar-price-unit { font-size: 15px; font-weight: 600; color: var(--color-ink-muted); }
    .mc-sidebar-balance { font-size: 12px; color: var(--color-ink-muted); margin-top: 6px; }
    .mc-sidebar-balance strong { color: var(--color-success); }
    .mc-cta { display: block; width: 100%; padding: 16px; background: var(--color-brand); color: var(--color-ink); border: none; border-radius: var(--radius); font-weight: 700; font-size: 15px; cursor: pointer; text-decoration: none; text-align: center; transition: background .15s; font-family: inherit; }
    .mc-cta:hover { background: var(--color-brand-dark); }
    .mc-cta.disabled { background: var(--color-soft); color: var(--color-ink-muted); cursor: not-allowed; border: 1px solid var(--color-line); pointer-events: none; }
    .mc-meta-list { margin-top: 18px; }
    .mc-meta-row { display: flex; align-items: center; gap: 10px; padding: 8px 0; border-bottom: 1px solid var(--color-line); font-size: 13px; }
    .mc-meta-row:last-child { border-bottom: none; }
    .mc-meta-row svg { flex-shrink: 0; color: var(--color-ink-muted); }
    .mc-meta-row span { color: var(--color-ink-muted); }
    .mc-meta-row strong { color: var(--color-ink); margin-left: auto; }
</style>

<div class="bd-page">
    <nav class="bd-breadcrumb">
        <a href="{{ route('app.catalog') }}">Katalóg</a>
        @if($bonus->category)
            <span class="sep">›</span>
            <a href="{{ route('app.catalog') }}">{{ $bonus->category->name }}</a>
        @endif
        <span class="sep">›</span>
        <span class="current">{{ $bonus->name }}</span>
    </nav>

    @if($bonus->isDigital())
    {{-- ══════════════════════════════════════════
         DIGITAL — masterclass landing page
    ══════════════════════════════════════════ --}}

    {{-- Cover hero --}}
    <div class="mc-cover">
        @if($bonus->hasMedia('hero'))
            <img src="{{ $bonus->getFirstMediaUrl('hero') }}" alt="{{ $bonus->name }}">
        @endif
        <div class="mc-cover-overlay"></div>
        <div class="mc-cover-content">
            <div class="mc-cover-tags">
                @if($bonus->category)
                    <span class="mc-cover-tag cat">{{ $bonus->category->name }}</span>
                @endif
                <span class="mc-cover-tag digital">Digitálny obsah</span>
            </div>
            <h1 class="mc-title">{{ $bonus->name }}</h1>
        </div>
    </div>

    <div class="mc-body">
        {{-- Left: about + what's included --}}
        <div>
            @if($bonus->description)
            <div>
                <div class="mc-section-title">O tomto obsahu</div>
                <p class="mc-desc">{{ $bonus->description }}</p>
            </div>
            @endif

            <div class="mc-section-title">Čo získate</div>
            <div class="mc-includes">
                <div class="mc-include">
                    <div class="mc-include-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    </div>
                    <div class="mc-include-text">
                        <strong>Stiahnutie súboru</strong>
                        <span>Po schválení získate okamžitý prístup k obsahu na stiahnutie.</span>
                    </div>
                </div>
                <div class="mc-include">
                    <div class="mc-include-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div class="mc-include-text">
                        <strong>Doživotný prístup</strong>
                        <span>Obsah zostane dostupný z histórie objednávok bez časového obmedzenia.</span>
                    </div>
                </div>
                <div class="mc-include">
                    <div class="mc-include-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                    </div>
                    <div class="mc-include-text">
                        <strong>Prístup na všetkých zariadeniach</strong>
                        <span>Pracujte z počítača, tabletu alebo mobilu kdekoľvek.</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: purchase sidebar --}}
        <div class="mc-sidebar">
            @if($existingOrder)
            {{-- Already purchased --}}
            <div style="text-align:center; padding: 20px 0 24px; border-bottom: 1px solid var(--color-line); margin-bottom: 20px;">
                <div style="width:52px; height:52px; border-radius:50%; background:var(--color-success-bg); display:grid; place-items:center; margin: 0 auto 12px;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--color-success)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <div style="font-size:15px; font-weight:700; color:var(--color-success); margin-bottom:4px;">Obsah zakúpený</div>
                <div style="font-size:13px; color:var(--color-ink-muted);">Máte prístup k tomuto obsahu.</div>
            </div>
            <a href="{{ route('app.content.show', $existingOrder) }}" class="mc-cta" style="background:var(--color-ink); color:#fff;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right:6px"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                Otvoriť obsah
            </a>
            @else
            <div class="mc-sidebar-price">
                <div class="mc-sidebar-price-num">{{ number_format($bonus->cost_points) }}</div>
                <div class="mc-sidebar-price-unit">bodov</div>
                @if($customer)
                    <div class="mc-sidebar-balance">
                        Po objednaní zostatok:
                        <strong>{{ number_format(max(0, $customer->balance() - $bonus->cost_points)) }} b</strong>
                    </div>
                @endif
            </div>

            @php
                $canOrder = $bonus->isInStock() &&
                            $customer && $customer->balance() >= $bonus->cost_points;
            @endphp

            <a
                href="{{ $canOrder ? route('app.checkout', $bonus->slug) : '#' }}"
                class="mc-cta {{ !$canOrder ? 'disabled' : '' }}"
            >
                @if(!$customer || $customer->balance() < $bonus->cost_points)
                    Nedostatok bodov
                @elseif(!$bonus->isInStock())
                    Vypredané
                @else
                    Získať prístup
                @endif
            </a>
            @endif

            <div class="mc-meta-list">
                <div class="mc-meta-row">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    <span>Formát</span>
                    <strong>Digitálny súbor</strong>
                </div>
                <div class="mc-meta-row">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <span>Schválenie</span>
                    <strong>1–3 prac. dni</strong>
                </div>
                <div class="mc-meta-row">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span>Prístup</span>
                    <strong>Doživotný</strong>
                </div>
            </div>
        </div>
    </div>

    @else
    {{-- ══════════════════════════════════════════
         PHYSICAL — original product layout
    ══════════════════════════════════════════ --}}

    <section class="bd-product">
        <div>
            <div class="bd-gallery-main">
                @if($bonus->hasMedia('hero'))
                    <img src="{{ $bonus->getFirstMediaUrl('hero') }}" alt="{{ $bonus->name }}">
                @else
                    <svg class="bd-gallery-placeholder" viewBox="0 0 100 100"><rect x="10" y="20" width="80" height="60" rx="6" fill="currentColor"/><circle cx="50" cy="16" r="10" fill="currentColor"/></svg>
                @endif
            </div>
        </div>

        <div>
            <div class="bd-tag-row">
                @if($bonus->category)
                    <span class="bd-tag cat">{{ $bonus->category->name }}</span>
                @endif
                <span class="bd-tag kind">Fyzický</span>
            </div>

            <h1 class="bd-title">{{ $bonus->name }}</h1>

            <div class="bd-price-block">
                <span class="bd-price-num">{{ number_format($bonus->cost_points) }}</span>
                <span class="bd-price-unit">bodov</span>
                @if($customer)
                    <div class="bd-price-meta">
                        Po objednaní vám zostane
                        <strong>{{ number_format(max(0, $customer->balance() - $bonus->cost_points)) }} bodov</strong>
                    </div>
                @endif
            </div>

            @if($bonus->description)
                <p class="bd-desc">{{ $bonus->description }}</p>
            @endif

            @if($bonus->hasVariants())
                <div class="bd-size-block">
                    <div class="bd-size-label">
                        <span>Veľkosť:
                            @if($selectedVariant)
                                <strong>{{ $selectedVariant }}</strong>
                            @else
                                <span style="color:var(--color-ink-muted);font-weight:400;">— nevybraná</span>
                            @endif
                        </span>
                    </div>
                    <div class="bd-size-grid">
                        @foreach($bonus->variants as $size => $stock)
                            <button
                                wire:click="selectVariant('{{ $size }}')"
                                class="bd-size-btn {{ $selectedVariant === $size ? 'selected' : '' }} {{ $stock <= 0 ? 'out' : '' }}"
                                {{ $stock <= 0 ? 'disabled' : '' }}
                            >{{ $size }}</button>
                        @endforeach
                    </div>
                </div>
            @elseif(!$bonus->isInStock())
                <div class="bd-out-of-stock">Tento bonus je momentálne vypredaný.</div>
            @endif

            <div class="bd-cta-row">
                @php
                    $canOrder = $bonus->isInStock() &&
                                (!$bonus->hasVariants() || ($selectedVariant && ($bonus->variants[$selectedVariant] ?? 0) > 0)) &&
                                $customer && $customer->balance() >= $bonus->cost_points;
                @endphp
                <a
                    href="{{ $canOrder ? route('app.checkout', $bonus->slug) : '#' }}"
                    class="bd-btn-primary {{ !$canOrder ? 'disabled' : '' }}"
                >
                    @if(!$customer || $customer->balance() < $bonus->cost_points)
                        Nedostatok bodov
                    @elseif($bonus->hasVariants() && !$selectedVariant)
                        Vyberte veľkosť
                    @elseif(!$bonus->isInStock())
                        Vypredané
                    @else
                        Objednať za {{ number_format($bonus->cost_points) }} bodov
                    @endif
                </a>
            </div>

            <div class="bd-info-blocks">
                <div class="bd-info-block">
                    <strong>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                        Doručenie
                    </strong>
                    <p>5–7 pracovných dní po schválení. Zdarma po celom Slovensku.</p>
                </div>
                <div class="bd-info-block">
                    <strong>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        Adresa
                    </strong>
                    <p>{{ $customer?->delivery_address ? implode(', ', array_filter((array)$customer->delivery_address)) : 'Adresa nastavená v profile.' }}</p>
                </div>
                <div class="bd-info-block">
                    <strong>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Schválenie
                    </strong>
                    <p>Objednávka prechádza manuálnym schválením do 1–3 pracovných dní.</p>
                </div>
            </div>
        </div>
    </section>
    @endif
</div>
</div>
