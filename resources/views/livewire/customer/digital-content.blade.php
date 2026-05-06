<div>
<style>
    .dc-page { max-width: 1280px; margin: 0 auto; padding: 0 0 80px; }

    /* Top nav */
    .dc-topbar { display: flex; align-items: center; gap: 12px; padding: 16px 48px 0; }
    .dc-back { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: var(--color-ink-muted); text-decoration: none; }
    .dc-back:hover { color: var(--color-ink); }
    .dc-topbar-sep { color: var(--color-line); font-size: 18px; }
    .dc-topbar-title { font-size: 13px; color: var(--color-ink-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

    /* Player area */
    .dc-player-wrap { margin: 20px 48px 0; border-radius: var(--radius-lg); overflow: hidden; background: #0f0f0e; position: relative; }
    .dc-player-wrap.pdf { aspect-ratio: auto; min-height: 680px; }
    .dc-player-wrap.video { aspect-ratio: 16/9; }
    .dc-player-wrap.file { aspect-ratio: auto; padding: 64px 40px; display: flex; flex-direction: column; align-items: center; justify-content: center; background: linear-gradient(135deg, #0f1318 0%, #1B3A6A 100%); }

    /* PDF viewer */
    .dc-pdf-frame { width: 100%; height: 100%; min-height: 680px; border: none; display: block; }

    /* Video player */
    .dc-video { width: 100%; height: 100%; display: block; }

    /* Generic file placeholder */
    .dc-file-icon { width: 80px; height: 80px; border-radius: 20px; background: rgba(255,255,255,.08); display: grid; place-items: center; margin-bottom: 20px; }
    .dc-file-name { font-size: 20px; font-weight: 700; color: #fff; margin-bottom: 8px; text-align: center; }
    .dc-file-sub { font-size: 13px; color: rgba(255,255,255,.5); margin-bottom: 32px; text-align: center; }
    .dc-file-download { display: inline-flex; align-items: center; gap: 10px; padding: 14px 28px; background: var(--color-brand); color: var(--color-ink); border-radius: var(--radius); font-weight: 700; font-size: 15px; text-decoration: none; transition: background .15s; }
    .dc-file-download:hover { background: var(--color-brand-dark); }

    /* No asset placeholder */
    .dc-no-asset { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 80px 40px; text-align: center; }
    .dc-no-asset-title { font-size: 18px; font-weight: 700; color: rgba(255,255,255,.7); margin-bottom: 8px; }
    .dc-no-asset-sub { font-size: 13px; color: rgba(255,255,255,.35); }

    /* Body layout */
    .dc-body { display: grid; grid-template-columns: 1fr 320px; gap: 28px; padding: 28px 48px 0; }
    @media (max-width: 960px) { .dc-body { grid-template-columns: 1fr; padding: 24px 20px 0; } .dc-player-wrap, .dc-topbar { margin-left: 20px; margin-right: 20px; } }
    @media (max-width: 600px) { .dc-player-wrap, .dc-topbar { margin-left: 16px; margin-right: 16px; } .dc-body { padding: 20px 16px 0; } }

    /* Product header in body */
    .dc-product-title { font-size: 26px; font-weight: 800; letter-spacing: -.02em; margin-bottom: 6px; }
    .dc-product-meta { display: flex; gap: 8px; align-items: center; margin-bottom: 16px; }
    .dc-meta-tag { padding: 3px 9px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; }
    .dc-meta-tag.cat { background: var(--color-soft); color: var(--color-ink); }
    .dc-meta-tag.digital { background: #EEF3FB; color: #1B4FA0; }
    .dc-desc { font-size: 15px; line-height: 1.7; color: var(--color-ink); margin-bottom: 24px; }
    .dc-section-title { font-size: 14px; font-weight: 700; color: var(--color-ink-muted); text-transform: uppercase; letter-spacing: .05em; margin-bottom: 12px; }
    .dc-includes { display: flex; flex-direction: column; gap: 8px; }
    .dc-include { display: flex; align-items: center; gap: 10px; padding: 10px 12px; background: var(--color-soft); border-radius: var(--radius); font-size: 13.5px; }
    .dc-include svg { color: var(--color-success); flex-shrink: 0; }

    /* Sidebar */
    .dc-sidebar { position: sticky; top: 24px; display: flex; flex-direction: column; gap: 14px; }
    .dc-sidebar-card { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); padding: 20px; }
    .dc-sidebar-title { font-size: 13px; font-weight: 700; color: var(--color-ink-muted); text-transform: uppercase; letter-spacing: .05em; margin-bottom: 14px; }
    .dc-download-btn { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 13px 20px; background: var(--color-ink); color: #fff; border: none; border-radius: var(--radius); font-weight: 700; font-size: 14px; text-decoration: none; transition: opacity .15s; cursor: pointer; margin-bottom: 10px; }
    .dc-download-btn:hover { opacity: .85; }
    .dc-download-meta { font-size: 12px; color: var(--color-ink-muted); text-align: center; }
    .dc-detail-row { display: flex; justify-content: space-between; align-items: center; padding: 7px 0; border-bottom: 1px solid var(--color-line); font-size: 13px; }
    .dc-detail-row:last-child { border-bottom: none; }
    .dc-detail-key { color: var(--color-ink-muted); }
    .dc-detail-val { font-weight: 600; }
    .dc-status-ok { display: inline-flex; align-items: center; gap: 5px; font-size: 12px; font-weight: 600; color: var(--color-success); }
    .dc-status-ok::before { content: ""; display: inline-block; width: 7px; height: 7px; border-radius: 50%; background: var(--color-success); }
</style>

@php
    $bonus    = $order->bonus;
    $assetPath = $bonus->digital_asset_path ?? '';
    $ext      = $assetPath ? strtolower(pathinfo($assetPath, PATHINFO_EXTENSION)) : '';
    $isPdf    = $ext === 'pdf';
    $isVideo  = in_array($ext, ['mp4', 'webm', 'mov', 'ogg']);
    $hasAsset = $assetPath && \Illuminate\Support\Facades\Storage::exists($assetPath);
@endphp

<div class="dc-page">
    {{-- Top navigation --}}
    <div class="dc-topbar">
        <a href="{{ route('app.orders') }}" class="dc-back">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            Objednávky
        </a>
        <span class="dc-topbar-sep">/</span>
        <span class="dc-topbar-title">{{ $bonus->name }}</span>
    </div>

    {{-- Content player --}}
    <div class="dc-player-wrap {{ $isPdf ? 'pdf' : ($isVideo ? 'video' : 'file') }}">
        @if(!$hasAsset)
            <div class="dc-no-asset">
                <div class="dc-file-icon">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.5)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                </div>
                <div class="dc-no-asset-title">Obsah ešte nebol nahraný</div>
                <div class="dc-no-asset-sub">Administrátor čoskoro pridá súbory k tomuto produktu.</div>
            </div>

        @elseif($isPdf)
            <iframe
                class="dc-pdf-frame"
                src="{{ route('app.orders.stream', $order) }}"
                title="{{ $bonus->name }}"
            ></iframe>

        @elseif($isVideo)
            <video class="dc-video" controls preload="metadata">
                <source src="{{ route('app.orders.stream', $order) }}" type="video/{{ $ext === 'mov' ? 'quicktime' : $ext }}">
                Váš prehliadač nepodporuje prehrávanie videa.
            </video>

        @else
            {{-- Generic file --}}
            <div class="dc-file-icon">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.6)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <div class="dc-file-name">{{ basename($assetPath) }}</div>
            <div class="dc-file-sub">Súbor je pripravený na stiahnutie.</div>
            <a href="{{ route('app.orders.download', $order) }}" class="dc-file-download">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Stiahnuť súbor
            </a>
        @endif
    </div>

    {{-- Body --}}
    <div class="dc-body">
        {{-- Left: description + features --}}
        <div>
            <h1 class="dc-product-title">{{ $bonus->name }}</h1>
            <div class="dc-product-meta">
                @if($bonus->category)
                    <span class="dc-meta-tag cat">{{ $bonus->category->name }}</span>
                @endif
                <span class="dc-meta-tag digital">Digitálny obsah</span>
            </div>

            @if($bonus->description)
                <p class="dc-desc">{{ $bonus->description }}</p>
            @endif

            <div class="dc-section-title">Váš prístup zahŕňa</div>
            <div class="dc-includes">
                <div class="dc-include">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Okamžitý prístup po zakúpení bez čakania na schválenie</span>
                </div>
                <div class="dc-include">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Stiahnutie súboru kedykoľvek z histórie objednávok</span>
                </div>
                <div class="dc-include">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Doživotný prístup — obsah neexpiruje</span>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="dc-sidebar">
            {{-- Download card --}}
            @if($hasAsset)
            <div class="dc-sidebar-card">
                <div class="dc-sidebar-title">Stiahnuť súbor</div>
                <a href="{{ route('app.orders.download', $order) }}" class="dc-download-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Stiahnuť
                    @if($ext) ({{ strtoupper($ext) }}) @endif
                </a>
                <div class="dc-download-meta">
                    @if($order->download_count > 0)
                        Stiahnuté <strong>{{ $order->download_count }}×</strong>
                        @if($order->last_downloaded_at)
                            · {{ $order->last_downloaded_at->translatedFormat('j. M Y') }}
                        @endif
                    @else
                        Ešte ste stiahli súbor prvýkrát.
                    @endif
                </div>
            </div>
            @endif

            {{-- Order info card --}}
            <div class="dc-sidebar-card">
                <div class="dc-sidebar-title">Vaša objednávka</div>
                <div class="dc-detail-row">
                    <span class="dc-detail-key">Číslo</span>
                    <span class="dc-detail-val">#{{ $order->id }}</span>
                </div>
                <div class="dc-detail-row">
                    <span class="dc-detail-key">Zakúpené</span>
                    <span class="dc-detail-val">{{ $order->created_at->translatedFormat('j. M Y') }}</span>
                </div>
                <div class="dc-detail-row">
                    <span class="dc-detail-key">Body</span>
                    <span class="dc-detail-val">{{ number_format($order->pointsSpend?->amount ?? 0) }} b</span>
                </div>
                <div class="dc-detail-row">
                    <span class="dc-detail-key">Stav</span>
                    <span class="dc-detail-val">
                        <span class="dc-status-ok">Aktívny prístup</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
