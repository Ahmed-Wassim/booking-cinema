<?php

namespace App\Models;

use App\Domain\Landlord\Enums\ThemeChangeRequestStatusEnum;
use App\Policies\TenantThemeChangeRequestPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[UsePolicy(TenantThemeChangeRequestPolicy::class)]
class TenantThemeChangeRequest extends Model
{
    protected $connection = 'central';

    protected $fillable = [
        'tenant_id',
        'current_template_id',
        'current_palette_id',
        'requested_template_id',
        'requested_palette_id',
        'status',
        'tenant_note',
        'admin_note',
        'requested_by_user_id',
        'requested_by_name',
        'requested_by_email',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'status' => ThemeChangeRequestStatusEnum::class,
        'reviewed_at' => 'datetime',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function currentTemplate(): BelongsTo
    {
        return $this->belongsTo(Template::class, 'current_template_id');
    }

    public function currentPalette(): BelongsTo
    {
        return $this->belongsTo(TemplatePalette::class, 'current_palette_id');
    }

    public function requestedTemplate(): BelongsTo
    {
        return $this->belongsTo(Template::class, 'requested_template_id');
    }

    public function requestedPalette(): BelongsTo
    {
        return $this->belongsTo(TemplatePalette::class, 'requested_palette_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isPending(): bool
    {
        return $this->status === ThemeChangeRequestStatusEnum::PENDING;
    }
}
