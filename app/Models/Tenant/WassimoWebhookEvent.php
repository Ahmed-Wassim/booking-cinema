<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class WassimoWebhookEvent extends Model
{
    protected $fillable = [
        'event_id',
        'event_type',
        'reference',
        'wassimo_payment_id',
        'payload',
        'processed_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'processed_at' => 'datetime',
    ];
}
