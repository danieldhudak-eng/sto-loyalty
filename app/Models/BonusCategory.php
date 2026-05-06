<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BonusCategory extends Model
{
    protected $fillable = ['slug', 'name', 'sort_order'];

    public function bonuses(): HasMany
    {
        return $this->hasMany(Bonus::class);
    }
}
