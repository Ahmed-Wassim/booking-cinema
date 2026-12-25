<?php

declare(strict_types=1);

namespace App\Domain\Landlord\Dashboard\Web\Template\Repositories\Interfaces;

interface ITemplateRepository
{
    public function listActiveWithPalettes(bool $freeOnly = false);

    public function listAllWithPalettesAndCounts();

    public function findWithPalettes(int $id);
}
