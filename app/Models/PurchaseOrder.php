<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrder extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'supplier_id',
        'po_number',
        'status',
        'notes',
        'expected_delivery_date',
        'approval_notes',
        'approved_at',
        'supplier_confirmed_at',
        'supplier_confirmed_delivery_date',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'expected_delivery_date'           => 'date:Y-m-d',
            'approved_at'                      => 'datetime',
            'supplier_confirmed_at'            => 'datetime',
            'supplier_confirmed_delivery_date' => 'date:Y-m-d',
            'closed_at'                        => 'datetime',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }
}
