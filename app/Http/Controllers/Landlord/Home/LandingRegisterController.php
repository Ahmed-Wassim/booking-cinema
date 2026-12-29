<?php

namespace App\Http\Controllers\Landlord\Home;

use App\Domain\Landlord\Dashboard\Web\RegistrationRequest\Services\Interfaces\IRegistrationRequestService;
use App\Domain\Landlord\Dashboard\Web\Template\Services\Interfaces\ITemplateService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\StoreRegistrationRequest;
use Illuminate\Http\Request;

class LandingRegisterController extends Controller
{
    public function __construct(
        protected IRegistrationRequestService $registrationRequestService,
        protected ITemplateService $templateService,
    ) {}

    public function create(Request $request)
    {
        $templates = $this->templateService->listForRegistration();
        $selectedPlanId = $request->integer('plan_id') ?: null;

        return view('auth.register', compact('templates', 'selectedPlanId'));
    }

    public function store(StoreRegistrationRequest $request)
    {
        $registrationRequest = $this->registrationRequestService->store($request->validated());

        $request->session()->put('pending_registration_id', $registrationRequest->id);

        $request->session()->put('selected_plan_id', $request->integer('plan_id') ?: null);

        $message = $registrationRequest->wasRecentlyCreated
            ? 'Registration submitted. Please select a plan and complete payment to activate your cinema!'
            : 'Resumed your unfinished registration. Please select a plan and complete payment to activate your cinema!';

        return redirect()->route('payment.plans')->with('success', $message);
    }
}
