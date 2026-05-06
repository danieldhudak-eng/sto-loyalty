<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PointsCredit extends Model
{
    protected $fillable = [
        'customer_id', 'sales_import_id', 'amount_initial', 'amount_remaining',
        'credited_at', 'expires_at', 'expired_at', 'source', 'source_ref', 'note',
    ];

    protected function casts(): array
    {
        return [
            'credited_at' => 'datetime',
            'expires_at'  => 'datetime',
            'expired_at'  => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function salesImport(): BelongsTo
    {
        return $this->belongsTo(SalesImport::class);
    }

    public function consumptions(): HasMany
    {
        return $this->hasMany(PointsConsumption::class);
    }

    public function expiryLog(): HasMany
    {
        return $this->hasMany(PointsExpiryLog::class);
    }

    public function isExpired(): bool
    {
        return $this->expired_at !== null || $this->expires_at->isPast();
    }

    public function isActive(): bool
    {
        return ! $this->isExpired() && $this->amount_remaining > 0;
    }
}
