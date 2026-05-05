<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductLot extends Model
{
    protected $fillable = ['product_id', 'lot_number', 'expiry_date', 'quantity', 'notes'];

    protected function casts(): array
    {
        return [
            'expiry_date' => 'date',
            'quantity'    => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date !== null && $this->expiry_date->isPast();
    }

    public function getExpiresSoonAttribute(): bool
    {
        return $this->expiry_date !== null
            && !$this->expiry_date->isPast()
            && $this->expiry_date->diffInDays(today()) <= 30;
    }
}
