<?php

declare(strict_types=1);

namespace App\Domain\Landlord\Dashboard\Web\ThemeChangeRequest\Services\Classes;

use App\Domain\Landlord\Dashboard\Web\ThemeChangeRequest\Repositories\Interfaces\IThemeChangeRequestRepository;
use App\Domain\Landlord\Dashboard\Web\ThemeChangeRequest\Services\Interfaces\IThemeChangeRequestService;
use App\Domain\Landlord\Enums\ThemeChangeRequestStatusEnum;
use App\Models\TenantThemeChangeRequest;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ThemeChangeRequestService implements IThemeChangeRequestService
{
    public function __construct(
        protected IThemeChangeRequestRepository $repository
    ) {}

    public function listByStatus(?string $status = null, int $perPage = 15)
    {
        return $this->repository->paginateByStatus($status, $perPage);
    }

    public function pendingCount(): int
    {
        return $this->repository->countPending();
    }

    public function approve(TenantThemeChangeRequest $request, int $reviewerId, ?string $adminNote = null): TenantThemeChangeRequest
    {
        if (! $request->isPending()) {
            throw new InvalidArgumentException('Only pending theme change requests can be approved.');
        }

        return DB::connection('central')->transaction(function () use ($request, $reviewerId, $adminNote) {
            $tenant = $request->tenant;
            if (! $tenant) {
                throw new InvalidArgumentException('Associated tenant was not found.');
            }

            $tenant->update([
                'template_id' => $request->requested_template_id,
                'template_palette_id' => $request->requested_palette_id,
            ]);

            $request->update([
                'status' => ThemeChangeRequestStatusEnum::APPROVED,
                'admin_note' => $adminNote ?: $request->admin_note,
                'reviewed_by' => $reviewerId,
                'reviewed_at' => now(),
            ]);

            return $request->fresh(['tenant', 'requestedTemplate', 'requestedPalette', 'reviewer']);
        });
    }

    public function reject(TenantThemeChangeRequest $request, int $reviewerId, ?string $adminNote = null): TenantThemeChangeRequest
    {
        if (! $request->isPending()) {
            throw new InvalidArgumentException('Only pending theme change requests can be rejected.');
        }

        $request->update([
            'status' => ThemeChangeRequestStatusEnum::REJECTED,
            'admin_note' => $adminNote ?: null,
            'reviewed_by' => $reviewerId,
            'reviewed_at' => now(),
        ]);

        return $request->fresh(['tenant', 'requestedTemplate', 'requestedPalette', 'reviewer']);
    }
}
