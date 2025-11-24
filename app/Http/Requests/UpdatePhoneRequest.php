<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePhoneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone_brand' => 'sometimes|required|string|max:100',
            'phone_model' => 'sometimes|required|string|max:100',
            'phone_price' => 'sometimes|required|numeric|min:0',
            'phone_display_size' => 'sometimes|required|integer|min:1',
            'phone_is_smartphone' => 'sometimes|boolean',
            'category_id' => 'nullable|exists:categories,id_category',
            'barcode' => 'nullable|string|max:255',
        ];
    }
}
