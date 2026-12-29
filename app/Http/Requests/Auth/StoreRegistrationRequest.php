<?php

namespace App\Http\Requests\Auth;

use App\Domain\Landlord\Enums\PaymentStatusEnum;
use App\Domain\Landlord\Enums\RegistrationRequestStatusEnum;
use App\Models\RegistrationRequest;
use App\Models\Template;
use App\Models\TemplatePalette;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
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
                    $this->validateDomainCanBeUsed((string) $value, $fail);
                },
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'bail',
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:'.User::class,
                function ($attribute, $value, $fail) {
                    $this->validateEmailCanBeUsed((string) $value, $fail);
                },
            ],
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

    private function validateDomainCanBeUsed(string $domain, callable $fail): void
    {
        $fullDomain = $this->fullDomain($domain);

        if (Domain::where('domain', $fullDomain)->exists()) {
            $fail('This booking subdomain is already in use.');

            return;
        }

        $existing = RegistrationRequest::query()->where('domain', $fullDomain)->first();

        if (! $existing) {
            return;
        }

        $conflict = $this->resumeConflict($existing, 'booking subdomain');

        if ($conflict !== null) {
            $fail($conflict);

            return;
        }

        $existingByEmail = RegistrationRequest::query()
            ->where('email', (string) $this->input('email'))
            ->first();

        if ($existingByEmail && ! $existingByEmail->is($existing)) {
            $fail('This email and booking subdomain belong to different registrations.');
        }
    }

    private function validateEmailCanBeUsed(string $email, callable $fail): void
    {
        $existing = RegistrationRequest::query()->where('email', $email)->first();

        if (! $existing) {
            return;
        }

        $conflict = $this->resumeConflict($existing, 'email');

        if ($conflict !== null) {
            $fail($conflict);

            return;
        }

        $domain = $this->input('domain');

        if (is_string($domain) && $domain !== '') {
            $existingByDomain = RegistrationRequest::query()
                ->where('domain', $this->fullDomain($domain))
                ->first();

            if ($existingByDomain && ! $existingByDomain->is($existing)) {
                $fail('This email and booking subdomain belong to different registrations.');
            }
        }
    }

    private function resumeConflict(RegistrationRequest $existing, string $subject): ?string
    {
        if ($existing->status === RegistrationRequestStatusEnum::PENDING) {
            if ($existing->payments()->where('status', PaymentStatusEnum::PAID)->exists()) {
                return "This {$subject} already has a paid registration awaiting approval.";
            }

            if ($existing->payments()->where('status', PaymentStatusEnum::PENDING)->exists()) {
                return "This {$subject} has a payment awaiting a result. Check the payment before continuing.";
            }

            if ($this->passwordMatches($existing)) {
                return null;
            }

            return "This {$subject} has an unfinished registration. Enter the password you originally chose to resume it.";
        }

        return $subject === 'email'
            ? 'The email has already been taken.'
            : 'This booking subdomain is already in use.';
    }

    private function passwordMatches(RegistrationRequest $existing): bool
    {
        try {
            return Hash::check((string) $this->input('password'), $existing->password);
        } catch (\Throwable) {
            return false;
        }
    }

    private function fullDomain(string $domain): string
    {
        return $domain.config('tenancy.tenant_domain_suffix', '.cinema.test');
    }
}
