<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use App\Policies\RegistrationRequestPolicy;
use App\Traits\Shared\ActiveTrait;
use App\Traits\Shared\CreatedAtRangeTrait;
use App\Traits\Shared\FilterTrait;
use App\Traits\Shared\SearchTrait;

use App\Domain\Landlord\Enums\PaymentStatusEnum;
use App\Domain\Landlord\Enums\RegistrationRequestStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[UsePolicy(RegistrationRequestPolicy::class)]
class RegistrationRequest extends Model
{
    use ActiveTrait, CreatedAtRangeTrait, FilterTrait, SearchTrait;

    use HasFactory;

    protected $fillable = [
        'company_name',
        'domain',
        'name',
        'email',
        'phone',
        'password',
        'plan_id',
        'template_id',
        'template_palette_id',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
        'status' => RegistrationRequestStatusEnum::class,
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function palette(): BelongsTo
    {
        return $this->belongsTo(TemplatePalette::class, 'template_palette_id');
    }

    public function payments(): MorphMany
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    public function getPaidPayment()
    {
        return $this->payments()
            ->where('status', PaymentStatusEnum::PAID)
            ->latest()
            ->first();
    }
}
