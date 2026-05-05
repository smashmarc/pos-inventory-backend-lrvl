<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class ReceivePurchaseOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items'                        => ['required', 'array', 'min:1'],
            'items.*.item_id'              => ['required', 'integer', 'exists:purchase_order_items,id'],
            'items.*.received_quantity'    => ['required', 'integer', 'min:1'],
            'items.*.discrepancy_notes'    => ['nullable', 'string', 'max:500'],
            'items.*.lot_number'           => ['nullable', 'string', 'max:100'],
            'items.*.expiry_date'          => ['nullable', 'date_format:Y-m-d'],
        ];
    }
}
