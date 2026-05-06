<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Bonus extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'bonus_category_id', 'slug', 'name', 'description', 'type',
        'cost_points', 'stock', 'variants', 'digital_asset_path',
        'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'variants'  => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BonusCategory::class, 'bonus_category_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('hero')->singleFile();
    }

    public function isDigital(): bool
    {
        return $this->type === 'digital';
    }

    public function isPhysical(): bool
    {
        return $this->type === 'physical';
    }

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    public function hasVariants(): bool
    {
        return ! empty($this->variants);
    }

    /** Stock for a specific variant size, or total stock if no variants. */
    public function stockForVariant(?string $size): int
    {
        if ($size === null || ! $this->hasVariants()) {
            return $this->stock;
        }

        return (int) ($this->variants[$size] ?? 0);
    }
}
