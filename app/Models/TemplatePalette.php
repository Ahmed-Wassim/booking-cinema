<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TemplatePalette extends Model
{
    protected $connection = 'central';

    protected $fillable = [
        'template_id',
        'slug',
        'name',
        'color_mode',
        'swatches',
        'tokens',
        'is_default',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'swatches' => 'array',
        'tokens' => 'array',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
