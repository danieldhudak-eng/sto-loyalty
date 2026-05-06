<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PointsConsumption extends Model
{
    protected $table = 'points_consumption';

    public $timestamps = false;

    protected $fillable = ['points_spend_id', 'points_credit_id', 'amount'];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function spend(): BelongsTo
    {
        return $this->belongsTo(PointsSpend::class, 'points_spend_id');
    }

    public function credit(): BelongsTo
    {
        return $this->belongsTo(PointsCredit::class, 'points_credit_id');
    }
}
