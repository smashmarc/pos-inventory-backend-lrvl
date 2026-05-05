<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePurchaseOrderRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $poId = $this->route('purchase_order')?->id;

        return [
            'supplier_id' => ['sometimes', 'integer', 'exists:suppliers,id'],
            'po_number' => ['sometimes', 'string', 'max:100', "unique:purchase_orders,po_number,{$poId}"],
            'notes'                  => ['nullable', 'string'],
            'expected_delivery_date' => ['nullable', 'date'],
            'items'                  => ['sometimes', 'array', 'min:1'],
            'items.*.product_id' => ['required_with:items', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required_with:items', 'integer', 'min:1'],
            'items.*.unit_cost' => ['required_with:items', 'numeric', 'min:0'],
        ];
    }
}
