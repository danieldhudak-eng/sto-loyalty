<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'customer_id', 'bonus_id', 'points_spend_id', 'status',
        'variant_selected', 'quantity', 'delivery_address',
        'admin_note', 'declined_reason', 'refund_credit_id',
        'download_count', 'last_downloaded_at',
        'accepted_at', 'declined_at', 'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'delivery_address'   => 'array',
            'last_downloaded_at' => 'datetime',
            'accepted_at'        => 'datetime',
            'declined_at'        => 'datetime',
            'delivered_at'       => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function bonus(): BelongsTo
    {
        return $this->belongsTo(Bonus::class);
    }

    public function pointsSpend(): BelongsTo
    {
        return $this->belongsTo(PointsSpend::class);
    }

    public function refundCredit(): BelongsTo
    {
        return $this->belongsTo(PointsCredit::class, 'refund_credit_id');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isAccepted(): bool
    {
        return $this->status === 'accepted';
    }

    public function isDeclined(): bool
    {
        return $this->status === 'declined';
    }

    public function canTransitionTo(string $newStatus): bool
    {
        $allowed = match ($this->status) {
            'pending'  => ['on_hold', 'accepted', 'declined'],
            'on_hold'  => ['pending', 'accepted', 'declined'],
            'accepted' => ['delivered', 'downloaded'],
            default    => [],
        };

        return in_array($newStatus, $allowed, strict: true);
    }
}
