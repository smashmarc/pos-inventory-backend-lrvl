<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class AdjustStockRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'type' => ['required', 'string', 'in:in,out,adjustment'],
            'quantity' => ['required', 'integer', 'min:0'],
            'reason' => ['nullable', 'string', 'max:500'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'date'             => ['required', 'date_format:Y-m-d'],
            'lot_number'       => ['nullable', 'string', 'max:100'],
            'expiry_date'      => ['nullable', 'date_format:Y-m-d'],
        ];
    }
}
