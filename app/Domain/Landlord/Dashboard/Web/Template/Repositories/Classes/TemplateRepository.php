<?php

declare(strict_types=1);

namespace App\Domain\Landlord\Dashboard\Web\Template\Repositories\Classes;

use App\Domain\Landlord\Dashboard\Web\Template\Repositories\Interfaces\ITemplateRepository;
use App\Domain\Shared\Repositories\Classes\AbstractRepository;
use App\Models\Template;

class TemplateRepository extends AbstractRepository implements ITemplateRepository
{
    public function listActiveWithPalettes(bool $freeOnly = false)
    {
        $query = Template::query()
            ->active()
            ->with(['activePalettes']);

        if ($freeOnly) {
            $query->free();
        }

        return $query->get();
    }

    public function listAllWithPalettesAndCounts()
    {
        return Template::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->with(['palettes'])
            ->withCount(['purchases'])
            ->get();
    }

    public function findWithPalettes(int $id)
    {
        return Template::query()
            ->with(['palettes'])
            ->findOrFail($id);
    }
}
