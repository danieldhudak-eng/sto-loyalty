<div>
<style>
    .cat-page { max-width: 1280px; margin: 0 auto; padding: 24px 32px 80px; }
    .cat-hero { margin-bottom: 24px; }
    .cat-hero h1 { font-size: 32px; font-weight: 800; letter-spacing: -0.025em; margin-bottom: 4px; }
    .cat-hero p { color: var(--color-ink-muted); font-size: 15px; }
    .cat-filters { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; margin-bottom: 28px; }
    .cat-search { flex: 1 1 280px; display: flex; align-items: center; gap: 8px; padding: 10px 14px; border: 1px solid var(--color-line); border-radius: var(--radius); background: var(--color-paper); transition: border-color .15s; }
    .cat-search:focus-within { border-color: var(--color-ink); }
    .cat-search input { border: none; outline: none; flex: 1; font-size: 14px; background: transparent; color: var(--color-ink); font-family: inherit; }
    .cat-chips { display: flex; gap: 8px; flex-wrap: wrap; }
    .cat-chip { padding: 8px 14px; border-radius: 999px; font-size: 13px; font-weight: 500; background: var(--color-soft); color: var(--color-ink); border: 1px solid transparent; cursor: pointer; user-select: none; transition: all .15s; }
    .cat-chip:hover { background: #EFEFEC; }
    .cat-chip.active { background: var(--color-ink); color: white; }
    .cat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; }
    @media (max-width: 1024px) { .cat-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 640px) { .cat-grid { grid-template-columns: 1fr; } .cat-page { padding: 20px 16px 60px; } }
    .cat-card { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); overflow: hidden; display: flex; flex-direction: column; transition: transform .2s ease, box-shadow .2s ease, border-color .2s; }
    .cat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(0,0,0,.10), 0 4px 8px rgba(0,0,0,.04); border-color: #D0D0D0; }
    .cat-card-hero { position: relative; aspect-ratio: 4/3; display: grid; place-items: center; overflow: hidden; background: linear-gradient(135deg, #ECECE9 0%, #D4D4D0 100%); }
    .cat-card-hero img { width: 100%; height: 100%; object-fit: cover; position: absolute; inset: 0; }
    .cat-tag-cat { position: absolute; top: 14px; left: 14px; padding: 5px 10px; background: rgba(255,255,255,0.95); backdrop-filter: blur(4px); font-size: 11px; font-weight: 600; color: var(--color-ink); border-radius: 4px; text-transform: uppercase; letter-spacing: 0.04em; }
    .cat-tag-kind { position: absolute; top: 14px; right: 14px; padding: 5px 9px; background: var(--color-ink); color: white; font-size: 11px; font-weight: 600; border-radius: 4px; letter-spacing: 0.02em; }
    .cat-tag-kind.digital { background: #1B4FA0; }
    .cat-tag-stock { position: absolute; bottom: 14px; right: 14px; padding: 4px 9px; background: var(--color-alert); color: white; font-size: 11px; font-weight: 600; border-radius: 4px; }
    .cat-card-body { padding: 22px; display: flex; flex-direction: column; flex: 1; }
    .cat-card-title { font-size: 18px; font-weight: 700; letter-spacing: -0.01em; margin-bottom: 8px; line-height: 1.25; }
    .cat-card-desc { font-size: 13.5px; color: var(--color-ink-muted); line-height: 1.55; margin-bottom: 18px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .cat-card-foot { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: auto; padding-top: 16px; border-top: 1px solid var(--color-line); }
    .cat-price { display: flex; align-items: baseline; gap: 4px; position: relative; }
    .cat-price-num { font-size: 30px; font-weight: 800; color: var(--color-ink); letter-spacing: -0.025em; line-height: 1; position: relative; }
    .cat-price-num::after { content: ""; position: absolute; left: 0; bottom: -3px; width: 100%; height: 4px; background: var(--color-brand); border-radius: 2px; z-index: -1; opacity: 0.7; }
    .cat-price-unit { font-size: 13px; font-weight: 600; color: var(--color-ink-muted); }
    .cat-order-btn { padding: 10px 20px; background: var(--color-brand); color: var(--color-ink); border: none; border-radius: var(--radius); font-weight: 700; font-size: 13px; cursor: pointer; transition: background .15s; font-family: inherit; text-decoration: none; display: inline-block; }
    .cat-order-btn:hover { background: var(--color-brand-dark); }
    .cat-order-btn.disabled { background: var(--color-soft); color: var(--color-ink-muted); cursor: not-allowed; pointer-events: none; border: 1px solid var(--color-line); }
    .cat-empty { grid-column: 1/-1; text-align: center; padding: 64px 24px; color: var(--color-ink-muted); font-size: 15px; }
    .cat-placeholder-svg { width: 60%; height: 60%; opacity: 0.25; }
</style>

<div class="cat-page">
    <div class="cat-hero">
        <h1>Katalóg bonusov</h1>
        <p>Vyberte si odmenu za vašu vernosť.</p>
    </div>

    <div class="cat-filters">
        <div class="cat-search">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#5A5A5A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input wire:model.live.debounce.300ms="search" placeholder="Hľadať bonus…" />
        </div>
        <div class="cat-chips">
            <button wire:click="$set('category', '')" class="cat-chip {{ $category === '' ? 'active' : '' }}">
                {{ __('catalog.all_categories') }}
            </button>
            @foreach($categories as $cat)
            <button wire:click="$set('category', '{{ $cat->slug }}')" class="cat-chip {{ $category === $cat->slug ? 'active' : '' }}">
                {{ $cat->name }}
            </button>
            @endforeach
        </div>
    </div>

    <div class="cat-grid">
        @forelse($bonuses as $bonus)
        <article class="cat-card">
            <div class="cat-card-hero">
                @if($bonus->hasMedia('hero'))
                    <img src="{{ $bonus->getFirstMediaUrl('hero') }}" alt="{{ $bonus->name }}">
                @else
                    <svg class="cat-placeholder-svg" viewBox="0 0 100 100"><rect x="20" y="30" width="60" height="40" rx="4" fill="currentColor"/><circle cx="50" cy="25" r="8" fill="currentColor"/></svg>
                @endif
                @if($bonus->category)
                    <span class="cat-tag-cat">{{ $bonus->category->name }}</span>
                @endif
                <span class="cat-tag-kind {{ $bonus->isDigital() ? 'digital' : '' }}">
                    {{ $bonus->isDigital() ? __('catalog.digital') : __('catalog.physical') }}
                </span>
                @if(!$bonus->hasVariants() && $bonus->stock > 0 && $bonus->stock <= 10)
                    <span class="cat-tag-stock">Posledných {{ $bonus->stock }} ks</span>
                @endif
            </div>
            <div class="cat-card-body">
                <h3 class="cat-card-title">{{ $bonus->name }}</h3>
                @if($bonus->description)
                    <p class="cat-card-desc">{{ $bonus->description }}</p>
                @endif
                <div class="cat-card-foot">
                    <div class="cat-price">
                        <span class="cat-price-num">{{ number_format($bonus->cost_points) }}</span>
                        <span class="cat-price-unit">{{ __('catalog.points') }}</span>
                    </div>
                    @if(!$bonus->hasVariants() && !$bonus->isInStock())
                        <span class="cat-order-btn disabled">{{ __('catalog.out_of_stock') }}</span>
                    @else
                        <a href="{{ route('app.bonus.show', $bonus->slug) }}" class="cat-order-btn">Zistiť viac</a>
                    @endif
                </div>
            </div>
        </article>
        @empty
        <div class="cat-empty">{{ __('catalog.empty_state') }}</div>
        @endforelse
    </div>
</div>
</div>
