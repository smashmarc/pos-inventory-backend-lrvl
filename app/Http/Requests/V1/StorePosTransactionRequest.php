<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class StorePosTransactionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.discount_amount' => ['sometimes', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,card,ewallet,split'],
            'amount_tendered' => ['required_if:payment_method,cash', 'nullable', 'numeric', 'min:0'],
            'payments' => ['required_if:payment_method,split', 'nullable', 'array', 'min:1'],
            'payments.*.method' => ['required_with:payments', 'in:cash,card,ewallet'],
            'payments.*.amount' => ['required_with:payments', 'numeric', 'min:0'],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
        ];
    }
}
