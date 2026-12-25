<?php

declare(strict_types=1);

namespace App\Domain\Landlord\Dashboard\Web\Template\Services\Interfaces;

use App\Models\Template;
use App\Models\TemplatePalette;

interface ITemplateService
{
    public function listAll();

    public function listForRegistration();

    public function findForEdit(int $id): Template;

    public function updateTemplate(int $id, array $data): Template;

    public function updatePalette(Template $template, TemplatePalette $palette, array $data): TemplatePalette;
}
