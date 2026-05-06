<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesEntry extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'sales_import_id', 'sap_id', 'company_name', 'sales_org',
        'gross_amount', 'currency', 'gross_eur', 'is_storno',
        'row_number', 'parse_error',
    ];

    protected function casts(): array
    {
        return [
            'gross_amount' => 'decimal:2',
            'gross_eur'    => 'decimal:6',
            'is_storno'    => 'boolean',
        ];
    }

    public function import(): BelongsTo
    {
        return $this->belongsTo(SalesImport::class, 'sales_import_id');
    }
}
