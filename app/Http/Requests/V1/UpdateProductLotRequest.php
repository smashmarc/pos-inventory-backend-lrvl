<?php
namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductLotRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $productId = $this->route('product')->id;
        $lotId     = $this->route('lot')->id;
        return [
            'lot_number'  => ['sometimes', 'string', 'max:100',
                Rule::unique('product_lots', 'lot_number')->where('product_id', $productId)->ignore($lotId)],
            'expiry_date' => ['nullable', 'date_format:Y-m-d'],
            'quantity'    => ['sometimes', 'integer', 'min:0'],
            'notes'       => ['nullable', 'string'],
        ];
    }
}
