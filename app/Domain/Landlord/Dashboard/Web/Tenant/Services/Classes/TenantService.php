<?php

declare(strict_types=1);

namespace App\Domain\Landlord\Dashboard\Web\Tenant\Services\Classes;

use App\Domain\Landlord\Dashboard\Web\Tenant\Repositories\Interfaces\ITenantRepository;
use App\Domain\Landlord\Dashboard\Web\Tenant\Services\Interfaces\ITenantService;
use Exception;

class TenantService implements ITenantService
{
    public function __construct(
        protected ITenantRepository $tenantRepository
    ) {}

    public function listAllTenants()
    {
        return $this->tenantRepository->retrieve(
            relations: ['domains', 'subscriptions.plan', 'wassimoAccount', 'template', 'palette']
        );
    }

    public function storeTenant(array $data)
    {
        try {
            $tenant = $this->tenantRepository->create([
                'id' => $data['id'],
                'company_name' => $data['company_name'],
                'template_id' => $data['template_id'],
                'template_palette_id' => $data['template_palette_id'],
            ]);

            $tenant->domains()->create([
                'domain' => $data['domain'],
            ]);

            if (isset($data['plan_id'])) {
                $subscriptionData = [
                    'plan_id' => $data['plan_id'],
                    'start_date' => now(),
                    'status' => 'active',
                ];

                if (isset($data['payment_id'])) {
                    $subscriptionData['payment_id'] = $data['payment_id'];
                }

                $tenant->subscriptions()->create($subscriptionData);
            }

            return $tenant;
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function editTenant(string $id)
    {
        return $this->tenantRepository->firstOrFail(['id' => $id], ['domains', 'subscriptions', 'template', 'palette']);
    }

    public function updateTenant(array $data, string $id)
    {
        try {
            $tenant = $this->tenantRepository->update([
                'id' => $data['id'],
                'company_name' => $data['company_name'],
                'template_id' => $data['template_id'],
                'template_palette_id' => $data['template_palette_id'],
            ], ['id' => $id]);

            $tenant->domains()->update([
                'domain' => $data['domain'],
            ]);

            if (isset($data['plan_id'])) {
                $activeSubscription = $tenant->subscriptions()->where('status', 'active')->first();
                if ($activeSubscription) {
                    $activeSubscription->update(['plan_id' => $data['plan_id']]);
                } else {
                    $tenant->subscriptions()->create([
                        'plan_id' => $data['plan_id'],
                        'start_date' => now(),
                        'status' => 'active',
                    ]);
                }
            }

            return $tenant;
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function deleteTenant(string $id)
    {
        return $this->tenantRepository->delete(['id' => $id]);
    }
}
