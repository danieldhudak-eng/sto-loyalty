<?php
declare(strict_types=1);
namespace App\Livewire\Admin;

use App\Models\Bonus;
use App\Models\BonusCategory;
use Livewire\Component;
use Livewire\WithFileUploads;

class BonusForm extends Component
{
    use WithFileUploads;

    public ?Bonus $bonus = null;
    public string $name = '';
    public string $slug = '';
    public int $bonusCategoryId = 0;
    public string $type = 'physical';
    public string $description = '';
    public int $costPoints = 0;
    public int $stock = 0;
    public string $variantsRaw = ''; // JSON string e.g. {"S":10,"M":20}
    public string $digitalAssetPath = '';
    public bool $isActive = true;
    public int $sortOrder = 0;
    public $heroImage = null;

    public function mount(?Bonus $bonus = null): void
    {
        if ($bonus && $bonus->exists) {
            $this->bonus = $bonus;
            $this->name = $bonus->name;
            $this->slug = $bonus->slug;
            $this->bonusCategoryId = $bonus->bonus_category_id ?? 0;
            $this->type = $bonus->type;
            $this->description = $bonus->description ?? '';
            $this->costPoints = $bonus->cost_points;
            $this->stock = $bonus->stock;
            $this->variantsRaw = $bonus->variants ? json_encode($bonus->variants) : '';
            $this->digitalAssetPath = $bonus->digital_asset_path ?? '';
            $this->isActive = $bonus->is_active;
            $this->sortOrder = $bonus->sort_order;
        }
    }

    public function save(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255'],
            'bonusCategoryId' => ['required', 'integer', 'exists:bonus_categories,id'],
            'type' => ['required', 'in:physical,digital'],
            'costPoints' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'heroImage' => ['nullable', 'image', 'max:5120'],
        ]);

        $variants = null;
        if ($this->variantsRaw) {
            $variants = json_decode($this->variantsRaw, true);
        }

        $data = [
            'name' => $this->name,
            'slug' => $this->slug,
            'bonus_category_id' => $this->bonusCategoryId,
            'type' => $this->type,
            'description' => $this->description ?: null,
            'cost_points' => $this->costPoints,
            'stock' => $this->stock,
            'variants' => $variants,
            'digital_asset_path' => $this->digitalAssetPath ?: null,
            'is_active' => $this->isActive,
            'sort_order' => $this->sortOrder,
        ];

        if ($this->bonus?->exists) {
            $this->bonus->update($data);
            $bonus = $this->bonus;
        } else {
            $bonus = Bonus::create($data);
        }

        if ($this->heroImage) {
            $bonus->clearMediaCollection('hero');
            $bonus->addMedia($this->heroImage->getRealPath())
                ->usingFileName(pathinfo($this->heroImage->getClientOriginalName(), PATHINFO_FILENAME) . '.' . $this->heroImage->getClientOriginalExtension())
                ->toMediaCollection('hero');
        }

        session()->flash('success', 'Bonus bol uložený.');
        $this->redirect(route('admin.bonuses.index'));
    }

    public function render()
    {
        $categories = BonusCategory::orderBy('sort_order')->get();

        return view('livewire.admin.bonus-form', compact('categories'))
            ->layout('layouts.admin', ['title' => $this->bonus?->exists ? 'Upraviť bonus' : 'Nový bonus']);
    }
}
