<?php

declare(strict_types=1);

namespace App\Http\Requests\Tenant\Dashboard\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreThemeChangeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'template_id' => ['required', 'integer'],
            'template_palette_id' => ['required', 'integer'],
            'tenant_note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
