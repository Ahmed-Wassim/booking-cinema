<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantWassimoAccount extends Model
{
    protected $connection = 'central';

    public const STATUS_PENDING = 'pending';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_DISABLED = 'disabled';

    protected $fillable = [
        'tenant_id',
        'api_token',
        'webhook_secret',
        'provider_account_id',
        'payment_method',
        'supported_currencies',
        'supported_methods',
        'status',
        'connection_tested_at',
        'webhook_tested_at',
    ];

    protected $hidden = [
        'api_token',
        'webhook_secret',
    ];

    protected $casts = [
        'api_token' => 'encrypted',
        'webhook_secret' => 'encrypted',
        'supported_currencies' => 'array',
        'supported_methods' => 'array',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE && ! empty($this->api_token);
    }
}
