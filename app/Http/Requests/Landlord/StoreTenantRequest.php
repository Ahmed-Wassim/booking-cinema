<?php

namespace App\Http\Requests\Landlord;

use Illuminate\Foundation\Http\FormRequest;

class StoreTenantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $suffix = config('tenancy.tenant_domain_suffix', '.cinema.test');
        if ($this->has('domain') && ! str_ends_with($this->domain, $suffix)) {
            $this->merge([
                'domain' => $this->domain . $suffix,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'id' => ['required', 'string', 'max:255', 'unique:tenants,id'],
            'domain' => ['required', 'string', 'max:255', 'unique:domains,domain'],
            'plan_id' => ['required', 'exists:plans,id'],
        ];
    }
}
