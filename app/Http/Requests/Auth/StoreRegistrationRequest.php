<?php

namespace App\Http\Requests\Auth;

use App\Models\RegistrationRequest;
use App\Models\Template;
use App\Models\TemplatePalette;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Stancl\Tenancy\Database\Models\Domain;

class StoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],
            'domain' => [
                'bail',
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9\-]+$/',
                function ($attribute, $value, $fail) {
                    $domain = $value . config('tenancy.tenant_domain_suffix', '.cinema.test');

                    if (Domain::where('domain', $domain)->exists()
                        || RegistrationRequest::where('domain', $domain)->exists()) {
                        $fail('This booking subdomain is already in use.');
                    }
                },
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class, 'unique:registration_requests,email'],
            'phone' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'template_id' => [
                'required',
                'integer',
                Rule::exists(Template::class, 'id')->where(fn ($query) => $query
                    ->where('is_active', true)
                    ->where('is_paid', false)),
            ],
            'template_palette_id' => [
                'required',
                'integer',
                Rule::exists(TemplatePalette::class, 'id')
                    ->where(fn ($query) => $query
                        ->where('template_id', $this->input('template_id'))
                        ->where('is_active', true)),
            ],
        ];
    }
}
