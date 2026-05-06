<div>
    {{-- Breadcrumb --}}
    <nav style="font-size:.8125rem; color:var(--color-ink-muted); margin-bottom:1rem;">
        <a href="{{ route('admin.bonuses.index') }}" style="color:var(--color-ink-muted); text-decoration:none;">Bonusy</a>
        <span style="margin:0 .375rem;">›</span>
        <span style="color:var(--color-ink);">{{ $this->bonus?->exists ? $this->bonus->name : 'Nový bonus' }}</span>
    </nav>

    {{-- Page title --}}
    <h1 style="font-size:1.5rem; font-weight:700; color:var(--color-ink); margin:0 0 1.5rem;">
        {{ $this->bonus?->exists ? 'Upraviť bonus' : 'Nový bonus' }}
    </h1>

    {{-- Flash success --}}
    @if(session('success'))
        <div style="padding:.75rem 1rem; background:var(--color-success-bg); color:var(--color-success); border-radius:var(--radius); margin-bottom:1.25rem; font-size:.875rem; font-weight:500;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form card --}}
    <div style="background:var(--color-paper); border:1px solid var(--color-line); border-radius:var(--radius-lg); padding:1.5rem;">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">

            {{-- Názov --}}
            <div style="grid-column:span 2;">
                <label style="display:block; font-size:.8125rem; font-weight:500; color:var(--color-ink-muted); margin-bottom:.25rem;">Názov *</label>
                <input
                    type="text"
                    wire:model="name"
                    style="width:100%; box-sizing:border-box; padding:.5rem .75rem; border:1px solid var(--color-line); border-radius:var(--radius); font-size:.875rem; color:var(--color-ink);"
                >
                @error('name') <p style="font-size:.75rem; color:var(--color-alert); margin:.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            {{-- Slug --}}
            <div>
                <label style="display:block; font-size:.8125rem; font-weight:500; color:var(--color-ink-muted); margin-bottom:.25rem;">Slug *</label>
                <input
                    type="text"
                    wire:model="slug"
                    style="width:100%; box-sizing:border-box; padding:.5rem .75rem; border:1px solid var(--color-line); border-radius:var(--radius); font-size:.875rem; color:var(--color-ink);"
                >
                @error('slug') <p style="font-size:.75rem; color:var(--color-alert); margin:.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            {{-- Kategória --}}
            <div>
                <label style="display:block; font-size:.8125rem; font-weight:500; color:var(--color-ink-muted); margin-bottom:.25rem;">Kategória *</label>
                <select
                    wire:model="bonusCategoryId"
                    style="width:100%; box-sizing:border-box; padding:.5rem .75rem; border:1px solid var(--color-line); border-radius:var(--radius); font-size:.875rem; color:var(--color-ink); background:var(--color-paper);"
                >
                    <option value="0">— Vybrať kategóriu —</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('bonusCategoryId') <p style="font-size:.75rem; color:var(--color-alert); margin:.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            {{-- Typ --}}
            <div>
                <label style="display:block; font-size:.8125rem; font-weight:500; color:var(--color-ink-muted); margin-bottom:.25rem;">Typ *</label>
                <select
                    wire:model.live="type"
                    style="width:100%; box-sizing:border-box; padding:.5rem .75rem; border:1px solid var(--color-line); border-radius:var(--radius); font-size:.875rem; color:var(--color-ink); background:var(--color-paper);"
                >
                    <option value="physical">Fyzický</option>
                    <option value="digital">Digitálny</option>
                </select>
                @error('type') <p style="font-size:.75rem; color:var(--color-alert); margin:.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            {{-- Cena v bodoch --}}
            <div>
                <label style="display:block; font-size:.8125rem; font-weight:500; color:var(--color-ink-muted); margin-bottom:.25rem;">Cena v bodoch *</label>
                <input
                    type="number"
                    wire:model="costPoints"
                    min="1"
                    style="width:100%; box-sizing:border-box; padding:.5rem .75rem; border:1px solid var(--color-line); border-radius:var(--radius); font-size:.875rem; color:var(--color-ink);"
                >
                @error('costPoints') <p style="font-size:.75rem; color:var(--color-alert); margin:.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            {{-- Sklad --}}
            <div>
                <label style="display:block; font-size:.8125rem; font-weight:500; color:var(--color-ink-muted); margin-bottom:.25rem;">Sklad *</label>
                <input
                    type="number"
                    wire:model="stock"
                    min="0"
                    style="width:100%; box-sizing:border-box; padding:.5rem .75rem; border:1px solid var(--color-line); border-radius:var(--radius); font-size:.875rem; color:var(--color-ink);"
                >
                @error('stock') <p style="font-size:.75rem; color:var(--color-alert); margin:.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            {{-- Varianty JSON --}}
            <div>
                <label style="display:block; font-size:.8125rem; font-weight:500; color:var(--color-ink-muted); margin-bottom:.25rem;">Varianty (JSON)</label>
                <input
                    type="text"
                    wire:model="variantsRaw"
                    placeholder='{"S":10,"M":5}'
                    style="width:100%; box-sizing:border-box; padding:.5rem .75rem; border:1px solid var(--color-line); border-radius:var(--radius); font-size:.875rem; font-family:monospace; color:var(--color-ink);"
                >
                @error('variantsRaw') <p style="font-size:.75rem; color:var(--color-alert); margin:.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            {{-- Cesta k súboru (shown when type=digital) --}}
            @if($type === 'digital')
            <div>
                <label style="display:block; font-size:.8125rem; font-weight:500; color:var(--color-ink-muted); margin-bottom:.25rem;">Cesta k súboru</label>
                <input
                    type="text"
                    wire:model="digitalAssetPath"
                    placeholder="napr. assets/vouchers/ebook.pdf"
                    style="width:100%; box-sizing:border-box; padding:.5rem .75rem; border:1px solid var(--color-line); border-radius:var(--radius); font-size:.875rem; color:var(--color-ink);"
                >
                @error('digitalAssetPath') <p style="font-size:.75rem; color:var(--color-alert); margin:.25rem 0 0;">{{ $message }}</p> @enderror
            </div>
            @endif

            {{-- Poradie --}}
            <div>
                <label style="display:block; font-size:.8125rem; font-weight:500; color:var(--color-ink-muted); margin-bottom:.25rem;">Poradie</label>
                <input
                    type="number"
                    wire:model="sortOrder"
                    min="0"
                    style="width:100%; box-sizing:border-box; padding:.5rem .75rem; border:1px solid var(--color-line); border-radius:var(--radius); font-size:.875rem; color:var(--color-ink);"
                >
                @error('sortOrder') <p style="font-size:.75rem; color:var(--color-alert); margin:.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            {{-- Popis --}}
            <div style="grid-column:span 2;">
                <label style="display:block; font-size:.8125rem; font-weight:500; color:var(--color-ink-muted); margin-bottom:.25rem;">Popis</label>
                <textarea
                    wire:model="description"
                    rows="4"
                    style="width:100%; box-sizing:border-box; padding:.5rem .75rem; border:1px solid var(--color-line); border-radius:var(--radius); font-size:.875rem; color:var(--color-ink); resize:vertical;"
                ></textarea>
                @error('description') <p style="font-size:.75rem; color:var(--color-alert); margin:.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            {{-- Aktívny --}}
            <div style="grid-column:span 2; display:flex; align-items:center; gap:.5rem;">
                <input
                    type="checkbox"
                    wire:model="isActive"
                    id="isActive"
                    style="width:1rem; height:1rem; accent-color:var(--color-brand);"
                >
                <label for="isActive" style="font-size:.875rem; font-weight:500; color:var(--color-ink); cursor:pointer;">Aktívny</label>
            </div>

            {{-- Obrázok --}}
            <div style="grid-column:span 2;">
                <label style="display:block; font-size:.8125rem; font-weight:500; color:var(--color-ink-muted); margin-bottom:.25rem;">Obrázok (hero)</label>
                <input
                    type="file"
                    wire:model="heroImage"
                    accept="image/*"
                    style="font-size:.875rem; color:var(--color-ink);"
                >
                @error('heroImage') <p style="font-size:.75rem; color:var(--color-alert); margin:.25rem 0 0;">{{ $message }}</p> @enderror

                {{-- Existing hero preview --}}
                @if($this->bonus?->exists && $this->bonus->hasMedia('hero'))
                    <div style="margin-top:.75rem;">
                        <p style="font-size:.75rem; color:var(--color-ink-muted); margin:0 0 .375rem;">Aktuálny obrázok:</p>
                        <img
                            src="{{ $this->bonus->getFirstMediaUrl('hero') }}"
                            alt="Hero"
                            style="max-width:160px; max-height:120px; border-radius:var(--radius); border:1px solid var(--color-line); object-fit:cover;"
                        >
                    </div>
                @endif

                {{-- Temporary upload preview --}}
                @if($heroImage)
                    <div style="margin-top:.75rem;">
                        <p style="font-size:.75rem; color:var(--color-ink-muted); margin:0 0 .375rem;">Náhľad:</p>
                        <img
                            src="{{ $heroImage->temporaryUrl() }}"
                            alt="Náhľad"
                            style="max-width:160px; max-height:120px; border-radius:var(--radius); border:1px solid var(--color-line); object-fit:cover;"
                        >
                    </div>
                @endif
            </div>

        </div>

        {{-- Actions --}}
        <div style="display:flex; align-items:center; gap:.75rem; margin-top:1.5rem; padding-top:1.25rem; border-top:1px solid var(--color-line);">
            <button
                wire:click="save"
                wire:loading.attr="disabled"
                style="padding:.5625rem 1.25rem; background:var(--color-brand); color:var(--color-brand-mustard); border:none; border-radius:var(--radius); font-size:.875rem; font-weight:600; cursor:pointer;"
                onmouseover="this.style.background='var(--color-brand-dark)'"
                onmouseout="this.style.background='var(--color-brand)'"
            >
                <span wire:loading.remove wire:target="save">Uložiť</span>
                <span wire:loading wire:target="save">Ukladám…</span>
            </button>
            <a
                href="{{ route('admin.bonuses.index') }}"
                style="font-size:.875rem; color:var(--color-ink-muted); text-decoration:none;"
            >Zrušiť</a>
        </div>
    </div>
</div>
