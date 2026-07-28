<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', 'unique:products'],
            'description' => ['nullable', 'string'],
            'unit' => ['sometimes', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:0'],
            'reorder_point' => ['sometimes', 'integer', 'min:0'],
            'is_active'     => ['sometimes', 'boolean'],
            'has_lots'      => ['sometimes', 'boolean'],
            'tracks_expiry' => ['sometimes', 'boolean'],
            'image'         => ['nullable', 'image', 'max:2048'],
        ];
    }
}
