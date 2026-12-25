<?php

namespace App\Models;

use App\Domain\Landlord\Enums\PaymentStatusEnum;
use App\Policies\PaymentPolicy;
use App\Traits\Shared\ActiveTrait;
use App\Traits\Shared\CreatedAtRangeTrait;
use App\Traits\Shared\FilterTrait;
use App\Traits\Shared\SearchTrait;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(PaymentPolicy::class)]
class Payment extends Model
{
    use ActiveTrait, CreatedAtRangeTrait, FilterTrait, SearchTrait;

    protected $fillable = [
        'registration_request_id',
        'plan_id',
        'transaction_ref',
        'payment_token',
        'reference',
        'wassimo_payment_id',
        'provider_account_id',
        'attempt_id',
        'method',
        'status',
        'amount',
        'currency',
        'callback_data',
    ];

    protected $casts = [
        'callback_data' => 'array',
        'amount' => 'decimal:2',
        'status' => PaymentStatusEnum::class,
    ];

    public function registrationRequest()
    {
        return $this->belongsTo(RegistrationRequest::class);
    }

    public function tenant()
    {
        return $this->hasOneThrough(
            Tenant::class,
            Subscription::class,
            'payment_id',
            'id',
            'id',
            'tenant_id'
        );
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class, 'payment_id');
    }

    // Scopes
    public function scopePaid($query)
    {
        return $query->where('status', PaymentStatusEnum::PAID);
    }

    public function scopePending($query)
    {
        return $query->where('status', PaymentStatusEnum::PENDING);
    }
}
