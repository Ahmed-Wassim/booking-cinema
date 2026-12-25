<?php

declare(strict_types=1);

namespace App\Domain\Landlord\Dashboard\Web\Template\Services\Classes;

use App\Domain\Landlord\Dashboard\Web\Template\Repositories\Interfaces\ITemplateRepository;
use App\Domain\Landlord\Dashboard\Web\Template\Services\Interfaces\ITemplateService;
use App\Models\Template;
use App\Models\TemplatePalette;
use Illuminate\Support\Facades\DB;

class TemplateService implements ITemplateService
{
    public function __construct(
        protected ITemplateRepository $templateRepository
    ) {}

    public function listAll()
    {
        return $this->templateRepository->listAllWithPalettesAndCounts();
    }

    public function listForRegistration()
    {
        return $this->templateRepository->listActiveWithPalettes(freeOnly: true);
    }

    public function findForEdit(int $id): Template
    {
        return $this->templateRepository->findWithPalettes($id);
    }

    public function updateTemplate(int $id, array $data): Template
    {
        $template = $this->findForEdit($id);
        $isPaid = (bool) $data['is_paid'];

        $template->update([
            'name' => $data['name'],
            'description' => $data['description'],
            'is_active' => (bool) $data['is_active'],
            'is_paid' => $isPaid,
            'price' => $isPaid ? $data['price'] : null,
            'currency' => strtoupper((string) $data['currency']),
            'sort_order' => (int) $data['sort_order'],
        ]);

        return $template->fresh(['palettes']);
    }

    public function updatePalette(Template $template, TemplatePalette $palette, array $data): TemplatePalette
    {
        abort_unless((int) $palette->template_id === (int) $template->id, 404);

        return DB::connection('central')->transaction(function () use ($template, $palette, $data) {
            $isDefault = (bool) ($data['is_default'] ?? false);

            if ($isDefault) {
                $template->palettes()->where('id', '!=', $palette->id)->update(['is_default' => false]);
            }

            $palette->update([
                'name' => $data['name'] ?? $palette->name,
                'is_active' => $isDefault ? true : (bool) ($data['is_active'] ?? $palette->is_active),
                'is_default' => $isDefault ?: $palette->is_default,
            ]);

            return $palette->fresh();
        });
    }
}
