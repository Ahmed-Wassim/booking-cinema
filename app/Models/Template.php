<?php

namespace App\Models;

use App\Policies\TemplatePolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[UsePolicy(TemplatePolicy::class)]
class Template extends Model
{
    protected $connection = 'central';

    protected $fillable = [
        'slug',
        'name',
        'description',
        'layout_type',
        'font_display',
        'font_body',
        'google_fonts_url',
        'color_mode',
        'is_paid',
        'price',
        'currency',
        'is_active',
        'sort_order',
        'meta',
    ];

    protected $casts = [
        'is_paid' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'sort_order' => 'integer',
        'meta' => 'array',
    ];

    public function palettes(): HasMany
    {
        return $this->hasMany(TemplatePalette::class)->orderBy('sort_order')->orderBy('id');
    }

    public function activePalettes(): HasMany
    {
        return $this->hasMany(TemplatePalette::class)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function defaultPalette(): HasOne
    {
        return $this->hasOne(TemplatePalette::class)
            ->where('is_default', true)
            ->where('is_active', true);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(TenantTemplatePurchase::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeFree(Builder $query): Builder
    {
        return $query->where('is_paid', false);
    }

    public function resolveDefaultPalette(): ?TemplatePalette
    {
        return $this->palettes->firstWhere('is_default', true)
            ?? $this->palettes->firstWhere('is_active', true)
            ?? $this->palettes->first();
    }
}
