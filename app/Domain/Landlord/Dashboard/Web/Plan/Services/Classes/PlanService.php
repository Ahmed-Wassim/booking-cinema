<?php

namespace App\Domain\Landlord\Dashboard\Web\Plan\Services\Classes;

use App\Domain\Landlord\Dashboard\Web\Plan\Repositories\Interfaces\IPlanRepository;
use App\Domain\Landlord\Dashboard\Web\Plan\Services\Interfaces\IPlanService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PlanService implements IPlanService
{
    public function __construct(
        protected IPlanRepository $planRepository
    ) {}

    public function listAllPlans(): Collection|array
    {
        return $this->planRepository->listAllBy(relations: ['features']);
    }

    public function storePlan(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            $plan = $this->planRepository->create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'price' => $data['price'],
                'currency' => $data['currency'],
                'billing_interval' => $data['billing_interval'],
            ]);

            foreach ($data['features'] ?? [] as $featureData) {
                $plan->features()->create($featureData);
            }

            return $plan;
        });
    }

    public function editPlan(string|int $id): Model
    {
        return $this->planRepository->firstOrFail(
            conditions: ['id' => (int) $id],
            relations: ['features']
        );
    }

    public function updatePlan(array $data, string|int $id): Model
    {
        return DB::transaction(function () use ($data, $id) {
            $plan = $this->planRepository->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'price' => $data['price'],
                'currency' => $data['currency'],
                'billing_interval' => $data['billing_interval'],
            ], ['id' => $id]);

            $plan->features()->delete();
            foreach ($data['features'] ?? [] as $featureData) {
                $plan->features()->create($featureData);
            }

            return $plan;
        });
    }

    public function deletePlan(string|int $id): bool
    {
        return DB::transaction(fn () => $this->planRepository->delete(['id' => $id]));
    }
}
