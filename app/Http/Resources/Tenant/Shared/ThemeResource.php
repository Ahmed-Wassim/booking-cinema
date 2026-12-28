<?php

declare(strict_types=1);

namespace App\Http\Resources\Tenant\Shared;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ThemeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'tenant_id' => $this->id,
            'cinema_name' => $this->displayName(),
            'content' => $this->site_content ?? [],
            'template' => new TemplateResource($this->whenLoaded('template')),
            'palette' => new TemplatePaletteResource($this->whenLoaded('palette')),
        ];
    }
}
