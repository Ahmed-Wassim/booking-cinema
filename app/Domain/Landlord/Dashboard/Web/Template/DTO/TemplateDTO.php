<?php

declare(strict_types=1);

namespace App\Domain\Landlord\Dashboard\Web\Template\DTO;

use App\Domain\Shared\DTO\DataTransferObject;

class TemplateDTO extends DataTransferObject
{
    public ?string $name;
    public ?string $description;
    public bool $is_active;
    public bool $is_paid;
    public ?string $price;
    public string $currency;
    public int $sort_order;

    public static function fromRequest(array $data): self
    {
        return new self([
            'name' => $data['name'] ?? null,
            'description' => $data['description'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? false),
            'is_paid' => (bool) ($data['is_paid'] ?? false),
            'price' => isset($data['price']) && $data['price'] !== '' ? (string) $data['price'] : null,
            'currency' => strtoupper((string) ($data['currency'] ?? 'AED')),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);
    }
}
