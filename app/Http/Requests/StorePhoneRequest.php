<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePhoneRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Si usas políticas o auth, ajusta; por ahora permitimos
        return true;
    }

    public function rules(): array
    {
        return [
            'phone_brand' => 'required|string|max:100',
            'phone_model' => 'required|string|max:100',
            'phone_price' => 'required|numeric|min:0',
            'phone_display_size' => 'required|integer|min:1',
            'phone_is_smartphone' => 'sometimes|boolean',
            'category_id' => 'nullable|exists:categories,id_category',
            'barcode' => 'nullable|string|max:255',
        ];
    }
}
