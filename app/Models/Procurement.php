<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Procurement extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'raw_material_id',
        'requested_by',
        'approved_by',
        'procurement_date',
        'supplier',
        'qty_requested',
        'qty_accepted',
        'qty_rejected',
        'total_cost',
        'receipt_photo',
        'no_receipt_note',
        'quality_note',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'procurement_date' => 'date',
            'qty_requested' => 'decimal:2',
            'qty_accepted' => 'decimal:2',
            'qty_rejected' => 'decimal:2',
            'total_cost' => 'decimal:2',
        ];
    }

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}