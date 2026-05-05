<?php
namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductLotRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $productId = $this->route('product')->id;
        return [
            'lot_number'  => ['required', 'string', 'max:100',
                Rule::unique('product_lots', 'lot_number')->where('product_id', $productId)],
            'expiry_date' => ['nullable', 'date_format:Y-m-d'],
            'quantity'    => ['required', 'integer', 'min:0'],
            'notes'       => ['nullable', 'string'],
        ];
    }
}
