<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PointsExpiryLog extends Model
{
    protected $table = 'points_expiry_log';

    public $timestamps = false;

    protected $fillable = [
        'points_credit_id', 'points_spend_id', 'expired_amount', 'run_date', 'expired_at',
    ];

    protected function casts(): array
    {
        return [
            'run_date'   => 'date',
            'expired_at' => 'datetime',
        ];
    }

    public function credit(): BelongsTo
    {
        return $this->belongsTo(PointsCredit::class, 'points_credit_id');
    }

    public function spend(): BelongsTo
    {
        return $this->belongsTo(PointsSpend::class, 'points_spend_id');
    }
}
