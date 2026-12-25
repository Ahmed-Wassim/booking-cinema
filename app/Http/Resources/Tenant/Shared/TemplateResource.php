<?php

declare(strict_types=1);

namespace App\Http\Resources\Tenant\Shared;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TemplateResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $unlockedIds = $request->attributes->get('unlocked_template_ids');

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'description' => $this->description,
            'layout_type' => $this->layout_type,
            'font_display' => $this->font_display,
            'font_body' => $this->font_body,
            'google_fonts_url' => $this->google_fonts_url,
            'color_mode' => $this->color_mode,
            'is_paid' => $this->is_paid,
            'price' => $this->price,
            'currency' => $this->currency,
            'meta' => $this->meta,
            'is_unlocked' => $this->when(
                is_array($unlockedIds),
                fn () => ! $this->is_paid || in_array($this->id, $unlockedIds, true)
            ),
            'palettes' => TemplatePaletteResource::collection($this->whenLoaded('activePalettes')),
        ];
    }
}
