<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerInvitation extends Model
{
    protected $fillable = [
        'customer_id', 'token', 'expires_at', 'accepted_at', 'sent_by_admin_id',
    ];

    protected function casts(): array
    {
        return [
            'expires_at'   => 'datetime',
            'accepted_at'  => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function sentByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sent_by_admin_id');
    }

    public function isValid(): bool
    {
        return $this->accepted_at === null && $this->expires_at->isFuture();
    }
}
