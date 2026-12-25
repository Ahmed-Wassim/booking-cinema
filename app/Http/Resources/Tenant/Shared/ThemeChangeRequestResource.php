<?php

declare(strict_types=1);

namespace App\Http\Resources\Tenant\Shared;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ThemeChangeRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'tenant_note' => $this->tenant_note,
            'admin_note' => $this->admin_note,
            'requested_by_name' => $this->requested_by_name,
            'reviewed_at' => $this->reviewed_at,
            'created_at' => $this->created_at,
            'current_template' => $this->whenLoaded('currentTemplate', fn () => [
                'id' => $this->currentTemplate->id,
                'slug' => $this->currentTemplate->slug,
                'name' => $this->currentTemplate->name,
            ]),
            'current_palette' => $this->whenLoaded('currentPalette', fn () => [
                'id' => $this->currentPalette->id,
                'slug' => $this->currentPalette->slug,
                'name' => $this->currentPalette->name,
                'swatches' => $this->currentPalette->swatches,
            ]),
            'requested_template' => $this->whenLoaded('requestedTemplate', fn () => [
                'id' => $this->requestedTemplate->id,
                'slug' => $this->requestedTemplate->slug,
                'name' => $this->requestedTemplate->name,
            ]),
            'requested_palette' => $this->whenLoaded('requestedPalette', fn () => [
                'id' => $this->requestedPalette->id,
                'slug' => $this->requestedPalette->slug,
                'name' => $this->requestedPalette->name,
                'swatches' => $this->requestedPalette->swatches,
            ]),
        ];
    }
}
