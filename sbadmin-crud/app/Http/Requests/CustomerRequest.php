<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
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
            'name' => ['required','string','min:3','max:120'],
            'document' => ['nullable','string','max:20'],
            'address' => ['nullable','string','min:10'],
            'phone' => ['nullable','string','max:30'],
            'email' => ['nullable','email','max:120'],
            'status' => ['required','boolean'],
        ];
    }

    protected function prepareForValidation(): void {
        $this->merge(['status' => (bool)$this->input('status', false)]);
    }
}
