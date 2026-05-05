<?php
namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductLotResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'product_id'   => $this->product_id,
            'lot_number'   => $this->lot_number,
            'expiry_date'  => $this->expiry_date?->toDateString(),
            'quantity'     => $this->quantity,
            'notes'        => $this->notes,
            'is_expired'   => $this->is_expired,
            'expires_soon' => $this->expires_soon,
            'product'      => new ProductResource($this->whenLoaded('product')),
            'created_at'   => $this->created_at->toIso8601String(),
        ];
    }
}
