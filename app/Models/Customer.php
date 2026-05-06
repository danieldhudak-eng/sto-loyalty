<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Customer extends Model
{
    /** @use HasFactory<CustomerFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id', 'sap_id', 'company_name', 'city',
        'sales_org', 'currency', 'email', 'status', 'delivery_address',
    ];

    protected function casts(): array
    {
        return [
            'delivery_address' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(CustomerInvitation::class);
    }

    public function latestInvitation(): HasOne
    {
        return $this->hasOne(CustomerInvitation::class)->latestOfMany();
    }

    public function pointsCredits(): HasMany
    {
        return $this->hasMany(PointsCredit::class);
    }

    public function pointsSpends(): HasMany
    {
        return $this->hasMany(PointsSpend::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /** Compute live balance — never store as column. */
    public function balance(): int
    {
        return (int) $this->pointsCredits()
            ->where('expires_at', '>', now())
            ->whereNull('expired_at')
            ->sum('amount_remaining');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isPendingInvite(): bool
    {
        return $this->status === 'pending_invite';
    }
}
