<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOpname extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'raw_material_id',
        'audited_by',
        'opname_date',
        'system_stock',
        'physical_stock',
        'variance',
        'adjust_stock',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'opname_date' => 'date',
            'system_stock' => 'decimal:2',
            'physical_stock' => 'decimal:2',
            'variance' => 'decimal:2',
            'adjust_stock' => 'boolean',
        ];
    }

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }

    public function auditor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'audited_by');
    }
}