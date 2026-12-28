<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant\Dashboard\Api;

use App\Domain\Tenant\Dashboard\Api\Appearance\Services\Interfaces\IAppearanceService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\Dashboard\Api\StoreThemeChangeRequest;
use App\Http\Requests\Tenant\Dashboard\Api\UpdateWebsiteContentRequest;
use App\Http\Resources\Tenant\Shared\TemplateResource;
use App\Http\Resources\Tenant\Shared\ThemeChangeRequestResource;
use App\Http\Resources\Tenant\Shared\ThemeResource;
use App\Models\Tenant;
use App\Models\Tenant\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use InvalidArgumentException;

class AppearanceController extends Controller
{
    public function __construct(
        protected IAppearanceService $appearanceService
    ) {}

    public function index(): JsonResponse
    {
        /** @var Tenant $tenant */
        $tenant = tenant();
        $data = $this->appearanceService->overview($tenant);

        return response()->json([
            'current' => new ThemeResource($data['tenant']),
            'unlocked_template_ids' => $data['unlocked_template_ids'],
            'pending_request' => $data['pending_request']
                ? new ThemeChangeRequestResource($data['pending_request'])
                : null,
            'history' => ThemeChangeRequestResource::collection($data['history']),
        ]);
    }

    public function templates(Request $request): AnonymousResourceCollection
    {
        /** @var Tenant $tenant */
        $tenant = tenant();
        $data = $this->appearanceService->catalog($tenant);

        $request->attributes->set('unlocked_template_ids', $data['unlocked_template_ids']);

        return TemplateResource::collection($data['templates']);
    }

    public function updateContent(UpdateWebsiteContentRequest $request): JsonResponse
    {
        /** @var Tenant $tenant */
        $tenant = tenant();
        $data = $request->validated();
        $content = array_filter($data['content'], fn ($value) => filled($value));

        $tenant->company_name = $data['cinema_name'];
        $tenant->site_content = $content;
        $tenant->save();

        return response()->json(['message' => 'Website content saved.']);
    }

    public function store(StoreThemeChangeRequest $request): JsonResponse|ThemeChangeRequestResource
    {
        /** @var Tenant $tenant */
        $tenant = tenant();
        /** @var User $user */
        $user = auth('tenant')->user();

        try {
            $changeRequest = $this->appearanceService->submitChangeRequest($tenant, $user, $request->validated());
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return (new ThemeChangeRequestResource($changeRequest))
            ->additional(['message' => 'Theme change request submitted for landlord approval.']);
    }

    public function destroy(string $id): JsonResponse
    {
        /** @var Tenant $tenant */
        $tenant = tenant();

        try {
            $this->appearanceService->cancelChangeRequest($tenant, (int) $id);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Theme change request cancelled.']);
    }
}
