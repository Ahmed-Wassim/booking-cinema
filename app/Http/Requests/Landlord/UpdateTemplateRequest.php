<?php

namespace App\Http\Requests\Landlord;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'is_paid' => $this->boolean('is_paid'),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['required', 'boolean'],
            'is_paid' => ['required', 'boolean'],
            'price' => ['nullable', 'required_if:is_paid,true', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ];
    }
}
