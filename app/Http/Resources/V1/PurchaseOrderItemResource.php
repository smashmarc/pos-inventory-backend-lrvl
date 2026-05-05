<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseOrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'quantity'           => $this->quantity,
            'unit_cost'          => $this->unit_cost,
            'received_quantity'  => $this->received_quantity,
            'discrepancy_notes'  => $this->discrepancy_notes,
            'is_fully_received'  => $this->isFullyReceived(),
            'product'            => new ProductResource($this->whenLoaded('product')),
        ];
    }
}
