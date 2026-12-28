<?php

declare(strict_types=1);

namespace App\Http\Requests\Tenant\Dashboard\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWebsiteContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = auth('tenant')->user();

        return $user?->hasRole('admin') || $user?->hasRole('super-admin');
    }

    public function rules(): array
    {
        return [
            'cinema_name' => ['required', 'string', 'max:255'],
            'content' => ['required', 'array:tagline,hero_title,hero_description,films_label'],
            'content.tagline' => ['nullable', 'string', 'max:255'],
            'content.hero_title' => ['nullable', 'string', 'max:255'],
            'content.hero_description' => ['nullable', 'string', 'max:1000'],
            'content.films_label' => ['nullable', 'string', 'max:255'],
        ];
    }
}
