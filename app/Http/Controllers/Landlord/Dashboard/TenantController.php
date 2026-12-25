<?php

namespace App\Http\Controllers\Landlord\Dashboard;

use App\Domain\Landlord\Dashboard\Web\Tenant\DTO\TenantDTO;
use App\Domain\Landlord\Dashboard\Web\Payment\Repositories\Interfaces\IPaymentRepository;
use App\Domain\Landlord\Dashboard\Web\Plan\Services\Interfaces\IPlanService;
use App\Domain\Landlord\Dashboard\Web\Template\Services\Interfaces\ITemplateService;
use App\Domain\Landlord\Dashboard\Web\Tenant\Services\Interfaces\ITenantService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Landlord\StoreTenantRequest;
use App\Http\Requests\Landlord\UpdateTenantRequest;

class TenantController extends Controller
{
    public function __construct(
        protected ITenantService $tenantService,
        protected IPlanService $planService,
        protected IPaymentRepository $paymentRepository,
        protected ITemplateService $templateService,
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tenants = $this->tenantService->listAllTenants();

        return view('landlord.tenants.index', compact('tenants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $plans = $this->planService->listAllPlans();
        $templates = $this->templateService->listAll();

        return view('landlord.tenants.create', compact('plans', 'templates'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTenantRequest $request)
    {
        $this->tenantService->storeTenant((array) TenantDTO::fromRequest($request->validated()));

        return redirect()->route('landlord.tenants.index')->with('success', 'Tenant created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tenant = $this->tenantService->editTenant($id);
        $plans = $this->planService->listAllPlans();
        $payments = $this->paymentRepository->getByTenant($id);
        $templates = $this->templateService->listAll();

        return view('landlord.tenants.edit', compact('tenant', 'plans', 'payments', 'templates'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTenantRequest $request, string $id)
    {
        $this->tenantService->updateTenant((array) TenantDTO::fromRequest($request->validated()), $id);

        return redirect()->route('landlord.tenants.index')->with('success', 'Tenant updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->tenantService->deleteTenant($id);

        return redirect()->route('landlord.tenants.index')->with('success', 'Tenant deleted successfully');
    }
}
