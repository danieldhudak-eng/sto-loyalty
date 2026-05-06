<div>
<style>
    .co-page { max-width: 980px; margin: 0 auto; padding: 32px; }
    .co-back { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: var(--color-ink-muted); text-decoration: none; margin-bottom: 16px; }
    .co-back:hover { color: var(--color-ink); }
    .co-title { font-size: 32px; font-weight: 800; letter-spacing: -0.025em; margin-bottom: 4px; }
    .co-lede { color: var(--color-ink-muted); font-size: 15px; margin-bottom: 32px; }
    .co-grid { display: grid; grid-template-columns: 1fr 380px; gap: 24px; align-items: start; }
    @media (max-width: 800px) { .co-grid { grid-template-columns: 1fr; } .co-page { padding: 20px 16px; } }
    .co-card { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); }
    .co-card + .co-card { margin-top: 16px; }
    .co-card-head { padding: 16px 24px; border-bottom: 1px solid var(--color-line); display: flex; align-items: center; justify-content: space-between; }
    .co-card-head h3 { font-size: 16px; font-weight: 700; display: flex; align-items: center; gap: 10px; }
    .co-step { display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; background: var(--color-ink); color: white; font-weight: 700; font-size: 12px; border-radius: 50%; flex-shrink: 0; }
    .co-card-head a { font-size: 13px; color: var(--color-ink-muted); text-decoration: none; font-weight: 500; }
    .co-card-body { padding: 20px 24px; }
    .co-product-summary { display: grid; grid-template-columns: 100px 1fr auto; gap: 16px; align-items: center; }
    @media (max-width: 500px) { .co-product-summary { grid-template-columns: 80px 1fr; } .co-cost { display: none; } }
    .co-product-thumb { aspect-ratio: 1; background: linear-gradient(135deg, #ECECE9 0%, #D4D4D0 100%); border-radius: var(--radius); display: grid; place-items: center; overflow: hidden; }
    .co-product-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .co-product-name { font-weight: 700; font-size: 16px; margin-bottom: 4px; }
    .co-product-meta { font-size: 13px; color: var(--color-ink-muted); margin-bottom: 8px; }
    .co-product-tag { display: inline-block; padding: 3px 8px; background: var(--color-soft); border-radius: 3px; font-size: 11px; font-weight: 600; }
    .co-cost { font-weight: 800; font-size: 24px; letter-spacing: -0.02em; white-space: nowrap; }
    .co-cost::after { content: " b"; font-size: 14px; color: var(--color-ink-muted); font-weight: 600; }
    .co-size-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; margin-top: 12px; }
    .co-size-btn { padding: 12px 8px; background: var(--color-paper); border: 1.5px solid var(--color-line); border-radius: var(--radius); font-weight: 600; font-size: 14px; cursor: pointer; transition: all .15s; font-family: inherit; color: var(--color-ink); text-align: center; }
    .co-size-btn:hover { border-color: var(--color-ink); }
    .co-size-btn.selected { border-color: var(--color-ink); background: var(--color-ink); color: white; }
    .co-size-btn.out { color: #BBB; cursor: not-allowed; text-decoration: line-through; }
    .co-size-label { font-size: 13px; font-weight: 600; margin-top: 16px; }
    .co-error { margin-top: 8px; color: var(--color-alert); font-size: 13px; }
    .co-note { width: 100%; min-height: 80px; padding: 12px 14px; border: 1px solid var(--color-line); border-radius: var(--radius); font-family: inherit; font-size: 14px; color: var(--color-ink); resize: vertical; }
    .co-note:focus { outline: none; border-color: var(--color-ink); }
    .co-note-hint { font-size: 12px; color: var(--color-ink-muted); margin-top: 6px; }
    .co-summary { background: var(--color-paper); border: 1px solid var(--color-line); border-radius: var(--radius-lg); padding: 24px; position: sticky; top: 32px; }
    .co-summary h3 { font-size: 16px; font-weight: 700; margin-bottom: 16px; }
    .co-summary-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; font-size: 14px; }
    .co-summary-row.total { padding-top: 16px; border-top: 1px solid var(--color-line); font-size: 16px; }
    .co-summary-row .lbl { color: var(--color-ink-muted); }
    .co-summary-row .val { font-weight: 700; }
    .co-summary-row.total .lbl { color: var(--color-ink); font-weight: 600; }
    .co-summary-row.total .val { font-size: 24px; font-weight: 800; letter-spacing: -0.02em; }
    .co-summary-row.deduct .val { color: var(--color-alert); }
    .co-balance-after { margin-top: 16px; padding: 16px; background: var(--color-brand-tint); border-radius: var(--radius); border-left: 3px solid var(--color-brand); }
    .co-balance-after .lbl { font-size: 12px; color: var(--color-brand-mustard); text-transform: uppercase; letter-spacing: 0.04em; font-weight: 600; margin-bottom: 4px; }
    .co-balance-after .val { font-weight: 800; font-size: 28px; letter-spacing: -0.02em; }
    .co-balance-after .val::after { content: " b"; font-size: 14px; color: var(--color-ink-muted); font-weight: 600; }
    .co-btn-confirm { width: 100%; margin-top: 24px; padding: 16px; background: var(--color-brand); color: var(--color-ink); border: none; border-radius: var(--radius); font-weight: 700; font-size: 15px; cursor: pointer; transition: background .15s; font-family: inherit; }
    .co-btn-confirm:hover { background: var(--color-brand-dark); }
    .co-btn-confirm:disabled { background: var(--color-soft); color: var(--color-ink-muted); cursor: not-allowed; border: 1px solid var(--color-line); }
    .co-btn-cancel { width: 100%; margin-top: 8px; padding: 12px; background: transparent; color: var(--color-ink-muted); border: none; font-weight: 500; font-size: 13px; cursor: pointer; font-family: inherit; text-decoration: underline; }
    .co-terms { margin-top: 16px; padding: 12px; background: var(--color-info-bg); color: var(--color-info-ink); border-radius: var(--radius); font-size: 12px; line-height: 1.5; }
    .co-balance-error { margin-top: 8px; padding: 12px 16px; background: var(--color-alert-bg); color: var(--color-alert); border-radius: var(--radius); font-size: 13px; }
</style>

@php
    $balance = $customer?->balance() ?? 0;
    $balanceAfter = max(0, $balance - $bonus->cost_points);
    $canAfford = $balance >= $bonus->cost_points;
@endphp

<div class="co-page">
    <a href="{{ route('app.bonus.show', $bonus->slug) }}" class="co-back">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Späť na detail
    </a>

    <h1 class="co-title">{{ __('checkout.title') }}</h1>
    <p class="co-lede">Skontrolujte detaily pred potvrdením.</p>

    <div class="co-grid">
        <div>
            <div class="co-card">
                <div class="co-card-head">
                    <h3><span class="co-step">1</span> Bonus</h3>
                    <a href="{{ route('app.bonus.show', $bonus->slug) }}">Zmeniť</a>
                </div>
                <div class="co-card-body">
                    <div class="co-product-summary">
                        <div class="co-product-thumb">
                            @if($bonus->hasMedia('hero'))
                                <img src="{{ $bonus->getFirstMediaUrl('hero') }}" alt="{{ $bonus->name }}">
                            @endif
                        </div>
                        <div>
                            <div class="co-product-name">{{ $bonus->name }}</div>
                            <div class="co-product-meta">
                                {{ $bonus->category?->name }}
                                @if($bonus->category && $selectedVariant) &nbsp;·&nbsp; @endif
                                @if($selectedVariant)<strong>{{ $selectedVariant }}</strong>@endif
                            </div>
                            <span class="co-product-tag">{{ $bonus->isDigital() ? 'Digitálny' : 'Fyzický' }}</span>
                        </div>
                        <div class="co-cost">{{ number_format($bonus->cost_points) }}</div>
                    </div>

                    @if($bonus->hasVariants())
                        <div class="co-size-label">
                            Veľkosť:
                            @if($selectedVariant) <strong>{{ $selectedVariant }}</strong>
                            @else <span style="color:var(--color-alert)">nevybraná</span>
                            @endif
                        </div>
                        <div class="co-size-grid">
                            @foreach($bonus->variants as $size => $stock)
                                <button
                                    wire:click="selectVariant('{{ $size }}')"
                                    class="co-size-btn {{ $selectedVariant === $size ? 'selected' : '' }} {{ $stock <= 0 ? 'out' : '' }}"
                                    {{ $stock <= 0 ? 'disabled' : '' }}
                                >{{ $size }}</button>
                            @endforeach
                        </div>
                        @error('variant') <div class="co-error">{{ $message }}</div> @enderror
                        @error('stock') <div class="co-error">{{ $message }}</div> @enderror
                    @endif
                </div>
            </div>

            @if($customer?->delivery_address && !$bonus->isDigital())
            <div class="co-card">
                <div class="co-card-head">
                    <h3><span class="co-step">2</span> Adresa doručenia</h3>
                </div>
                <div class="co-card-body">
                    <div style="font-size:14px;line-height:1.6;">
                        @foreach((array)$customer->delivery_address as $line)
                            @if($line){{ $line }}<br>@endif
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <div class="co-card" style="margin-top:16px;">
                <div class="co-card-head">
                    <h3><span class="co-step">{{ !$bonus->isDigital() ? '3' : '2' }}</span> Poznámka</h3>
                </div>
                <div class="co-card-body">
                    <textarea wire:model="note" class="co-note" placeholder="Voliteľná poznámka k objednávke…"></textarea>
                    <div class="co-note-hint">Napr. špeciálne požiadavky, preferovaný termín.</div>
                </div>
            </div>
        </div>

        <div class="co-summary">
            <h3>Súhrn</h3>

            <div class="co-summary-row">
                <span class="lbl">Aktuálny zostatok</span>
                <span class="val">{{ number_format($balance) }} b</span>
            </div>
            <div class="co-summary-row deduct">
                <span class="lbl">Odpočet bodov</span>
                <span class="val">−{{ number_format($bonus->cost_points) }} b</span>
            </div>
            <div class="co-summary-row total">
                <span class="lbl">Celkovo</span>
                <span class="val">{{ number_format($bonus->cost_points) }} b</span>
            </div>

            <div class="co-balance-after">
                <div class="lbl">{{ __('checkout.balance_after') }}</div>
                <div class="val" style="{{ !$canAfford ? 'color:var(--color-alert)' : '' }}">{{ number_format($balanceAfter) }}</div>
            </div>

            @error('balance')
                <div class="co-balance-error">{{ $message }}</div>
            @enderror

            <button
                wire:click="placeOrder"
                wire:loading.attr="disabled"
                class="co-btn-confirm"
                {{ (!$canAfford || ($bonus->hasVariants() && !$selectedVariant)) ? 'disabled' : '' }}
            >
                <span wire:loading.remove>{{ __('checkout.confirm') }}</span>
                <span wire:loading>Spracovávam…</span>
            </button>

            <a href="{{ route('app.catalog') }}" class="co-btn-cancel">{{ __('checkout.cancel') }}</a>

            <div class="co-terms">
                @if($bonus->isDigital())
                    Digitálny obsah bude dostupný <strong>ihneď po potvrdení</strong>. Body sa odpočítajú okamžite.
                @else
                    Objednávka podlieha schváleniu administrátorom. Body budú odpočítané ihneď, no pri zamietnutí vám budú vrátené.
                @endif
            </div>
        </div>
    </div>
</div>
</div>
