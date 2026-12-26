<?php

namespace App\Models;

use App\Domain\Landlord\Enums\PaymentStatusEnum;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use App\Policies\TenantPolicy;
use App\Traits\Shared\ActiveTrait;
use App\Traits\Shared\CreatedAtRangeTrait;
use App\Traits\Shared\FilterTrait;
use App\Traits\Shared\SearchTrait;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use App\Models\Subscription;

#[UsePolicy(TenantPolicy::class)]
class Tenant extends BaseTenant implements TenantWithDatabase
{
    use ActiveTrait, CreatedAtRangeTrait, FilterTrait, HasDatabase, HasDomains, SearchTrait;

    public static function getCustomColumns(): array
    {
        return [
            'id',
            'company_name',
            'template_id',
            'template_palette_id',
        ];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function wassimoAccount()
    {
        return $this->hasOne(TenantWassimoAccount::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function palette(): BelongsTo
    {
        return $this->belongsTo(TemplatePalette::class, 'template_palette_id');
    }

    public function themeChangeRequests(): HasMany
    {
        return $this->hasMany(TenantThemeChangeRequest::class);
    }

    public function templatePurchases(): HasMany
    {
        return $this->hasMany(TenantTemplatePurchase::class);
    }

    /**
     * @return array<int, int>
     */
    public function unlockedTemplateIds(): array
    {
        return $this->templatePurchases()
            ->whereHas('payments', fn ($query) => $query->where('status', PaymentStatusEnum::PAID))
            ->pluck('template_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    public function displayName(): string
    {
        if (! empty($this->company_name)) {
            return (string) $this->company_name;
        }

        return ucwords(str_replace(['-', '_'], ' ', (string) $this->id));
    }
}
