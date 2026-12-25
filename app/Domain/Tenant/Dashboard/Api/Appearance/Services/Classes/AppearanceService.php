<?php

declare(strict_types=1);

namespace App\Domain\Tenant\Dashboard\Api\Appearance\Services\Classes;

use App\Domain\Landlord\Enums\ThemeChangeRequestStatusEnum;
use App\Domain\Tenant\Dashboard\Api\Appearance\Services\Interfaces\IAppearanceService;
use App\Models\Template;
use App\Models\TemplatePalette;
use App\Models\Tenant;
use App\Models\Tenant\User;
use App\Models\TenantThemeChangeRequest;
use InvalidArgumentException;

class AppearanceService implements IAppearanceService
{
    public function overview(Tenant $tenant): array
    {
        $tenant->loadMissing(['template', 'palette']);

        $history = TenantThemeChangeRequest::query()
            ->where('tenant_id', $tenant->id)
            ->with(['currentTemplate', 'currentPalette', 'requestedTemplate', 'requestedPalette'])
            ->latest()
            ->limit(25)
            ->get();

        return [
            'tenant' => $tenant,
            'unlocked_template_ids' => $tenant->unlockedTemplateIds(),
            'pending_request' => $history->firstWhere('status', ThemeChangeRequestStatusEnum::PENDING),
            'history' => $history,
        ];
    }

    public function catalog(Tenant $tenant): array
    {
        return [
            'templates' => Template::query()->active()->with(['activePalettes'])->get(),
            'unlocked_template_ids' => $tenant->unlockedTemplateIds(),
        ];
    }

    public function submitChangeRequest(Tenant $tenant, User $user, array $data): TenantThemeChangeRequest
    {
        $hasPending = TenantThemeChangeRequest::query()
            ->where('tenant_id', $tenant->id)
            ->where('status', ThemeChangeRequestStatusEnum::PENDING->value)
            ->exists();

        if ($hasPending) {
            throw new InvalidArgumentException('You already have a pending theme change request. Cancel it before submitting a new one.');
        }

        $template = Template::query()->active()->findOrFail((int) $data['template_id']);
        $palette = TemplatePalette::query()->active()->findOrFail((int) $data['template_palette_id']);

        if ($palette->template_id !== $template->id) {
            throw new InvalidArgumentException('Selected palette does not belong to the chosen template.');
        }

        if ($template->is_paid && ! in_array($template->id, $tenant->unlockedTemplateIds(), true)) {
            throw new InvalidArgumentException('This is a paid template and has not been unlocked for your cinema yet.');
        }

        if ($tenant->template_id === $template->id && $tenant->template_palette_id === $palette->id) {
            throw new InvalidArgumentException('You are already using this template and color palette.');
        }

        $changeRequest = TenantThemeChangeRequest::query()->create([
            'tenant_id' => $tenant->id,
            'current_template_id' => $tenant->template_id,
            'current_palette_id' => $tenant->template_palette_id,
            'requested_template_id' => $template->id,
            'requested_palette_id' => $palette->id,
            'status' => ThemeChangeRequestStatusEnum::PENDING,
            'tenant_note' => $data['tenant_note'] ?? null,
            'requested_by_user_id' => $user->id,
            'requested_by_name' => $user->name,
            'requested_by_email' => $user->email,
        ]);

        return $changeRequest->load(['currentTemplate', 'currentPalette', 'requestedTemplate', 'requestedPalette']);
    }

    public function cancelChangeRequest(Tenant $tenant, int $requestId): void
    {
        $request = TenantThemeChangeRequest::query()
            ->where('tenant_id', $tenant->id)
            ->findOrFail($requestId);

        if (! $request->isPending()) {
            throw new InvalidArgumentException('Only pending requests can be cancelled.');
        }

        $request->update(['status' => ThemeChangeRequestStatusEnum::CANCELLED]);
    }
}
