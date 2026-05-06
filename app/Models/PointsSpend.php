<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PointsSpend extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'customer_id', 'order_id', 'amount', 'type', 'sales_import_id',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function consumptions(): HasMany
    {
        return $this->hasMany(PointsConsumption::class);
    }
}
