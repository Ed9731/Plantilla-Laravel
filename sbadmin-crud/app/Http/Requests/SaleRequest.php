<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'seller_id'   => ['required','exists:sellers,id'],
            'customer_id' => ['required','exists:customers,id'],
            'issued_at'   => ['required','date'],
            'items'                 => ['required','array','min:1'],
            'items.*.product_id'    => ['required','exists:products,id'],
            'items.*.quantity'      => ['required','integer','min:1'],
            'items.*.unit_price'    => ['required','numeric','min:0'],
            'items.*.discount'      => ['nullable','numeric','min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'seller_id.required' => 'Selecciona un vendedor.',
            'customer_id.required' => 'Selecciona un cliente.',
            'issued_at.required' => 'Indica la fecha y hora.',
            'items.required' => 'Agrega al menos un ítem.',

            'items.*.product_id.required' => 'Selecciona un producto con stock.',
            'items.*.product_id.exists'   => 'Producto inválido.',
            'items.*.quantity.required'   => 'Seleccione un producto con stock.',
            'items.*.quantity.integer'    => 'La cantidad debe ser entera.',
            'items.*.quantity.min'        => 'La cantidad mínima es 1.',
            'items.*.unit_price.required' => 'Indica el precio unitario.',
            'items.*.unit_price.numeric'  => 'El precio debe ser numérico.',
            'items.*.unit_price.min'      => 'El precio no puede ser negativo.',
            'items.*.discount.numeric'    => 'El descuento debe ser numérico.',
            'items.*.discount.min'        => 'El descuento no puede ser negativo.',
        ];
    }

    protected function prepareForValidation(): void {
        $this->merge(['status' => (bool)$this->input('status', false)]);
    }
}
