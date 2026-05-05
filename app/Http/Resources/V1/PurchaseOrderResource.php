<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                               => $this->id,
            'po_number'                        => $this->po_number,
            'status'                           => $this->status,
            'notes'                            => $this->notes,
            'expected_delivery_date'           => $this->expected_delivery_date?->toDateString(),
            'approval_notes'                   => $this->approval_notes,
            'approved_at'                      => $this->approved_at?->toIso8601String(),
            'supplier_confirmed_at'            => $this->supplier_confirmed_at?->toIso8601String(),
            'supplier_confirmed_delivery_date' => $this->supplier_confirmed_delivery_date?->toDateString(),
            'closed_at'                        => $this->closed_at?->toIso8601String(),
            'supplier'                         => new SupplierResource($this->whenLoaded('supplier')),
            'items'                            => PurchaseOrderItemResource::collection($this->whenLoaded('items')),
            'created_at'                       => $this->created_at->toIso8601String(),
            'updated_at'                       => $this->updated_at->toIso8601String(),
        ];
    }
}
