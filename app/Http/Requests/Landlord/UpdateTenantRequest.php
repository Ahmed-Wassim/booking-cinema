<?php

namespace App\Http\Requests\Landlord;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTenantRequest extends FormRequest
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
            'id' => ['required', 'string', 'max:255', Rule::unique('tenants', 'id')->ignore($this->route('tenant'))],
            'company_name' => ['required', 'string', 'max:255'],
            'domain' => ['required', 'string', 'max:255', Rule::unique('domains', 'domain')->ignore($this->route('tenant'), 'tenant_id')],
            'plan_id' => ['required', 'exists:plans,id'],
            'template_id' => ['required', 'exists:templates,id'],
            'template_palette_id' => ['required', 'exists:template_palettes,id'],
        ];
    }
}
