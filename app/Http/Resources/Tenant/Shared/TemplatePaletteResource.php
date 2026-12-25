<?php

declare(strict_types=1);

namespace App\Http\Resources\Tenant\Shared;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TemplatePaletteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'color_mode' => $this->color_mode,
            'swatches' => $this->swatches,
            'tokens' => $this->tokens,
            'is_default' => $this->is_default,
        ];
    }
}
