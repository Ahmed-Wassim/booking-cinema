<?php

declare(strict_types=1);

namespace App\Domain\Landlord\Dashboard\Web\ThemeChangeRequest\Repositories\Interfaces;

interface IThemeChangeRequestRepository
{
    public function paginateByStatus(?string $status = null, int $perPage = 15);

    public function countPending(): int;
}
