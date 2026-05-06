<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesImport extends Model
{
    protected $fillable = [
        'filename', 'file_hash', 'period', 'sales_org', 'status',
        'row_count', 'customer_count', 'total_points',
        'committed_at', 'reverted_at', 'uploaded_by', 'committed_by', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'committed_at' => 'datetime',
            'reverted_at'  => 'datetime',
        ];
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function committedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'committed_by');
    }

    public function entries(): HasMany
    {
        return $this->hasMany(SalesEntry::class);
    }

    public function pointsCredits(): HasMany
    {
        return $this->hasMany(PointsCredit::class);
    }

    public function isCommitted(): bool
    {
        return $this->status === 'committed';
    }
}
