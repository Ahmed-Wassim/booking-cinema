<?php

declare(strict_types=1);

namespace App\Domain\Landlord\Dashboard\Web\Tenant\DTO;

use App\Domain\Shared\DTO\DataTransferObject;

class TenantDTO extends DataTransferObject
{
    public string $id;

    public ?string $company_name;

    public string $domain;

    public ?int $plan_id;

    public ?int $template_id;

    public ?int $template_palette_id;

    public static function fromRequest(array $data): self
    {
        return new self([
            'id' => $data['id'],
            'company_name' => $data['company_name'] ?? null,
            'domain' => $data['domain'],
            'plan_id' => isset($data['plan_id']) ? (int) $data['plan_id'] : null,
            'template_id' => isset($data['template_id']) ? (int) $data['template_id'] : null,
            'template_palette_id' => isset($data['template_palette_id']) ? (int) $data['template_palette_id'] : null,
        ]);
    }
}
