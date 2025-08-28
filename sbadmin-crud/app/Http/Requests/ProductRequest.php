<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'status' => (bool) $this->input('status', false),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'min:3', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'price'       => ['required', 'numeric', 'min:0'],
            'stock'       => ['required','integer','min:0'],
            'status'      => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'El :attribute es obligatorio.',
            'name.min'       => 'El :attribute debe tener al menos :min caracteres.',
            'name.max'       => 'El :attribute no debe superar :max caracteres.',
            'price.required' => 'El :attribute es obligatorio.',
            'price.numeric'  => 'El :attribute debe ser numérico.',
            'price.min'      => 'El :attribute no puede ser negativo.',
        ];
    }

    // Nombres “bonitos” de los atributos
    public function attributes(): array
    {
        return [
            'name'        => 'nombre',
            'description' => 'descripción',
            'price'       => 'precio',
            'stock' => 'stock',
            'status'      => 'estado',
        ];
    }
}
