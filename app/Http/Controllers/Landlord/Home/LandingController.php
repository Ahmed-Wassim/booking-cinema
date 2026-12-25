<?php

namespace App\Http\Controllers\Landlord\Home;

use App\Domain\Landlord\Dashboard\Web\Plan\Services\Interfaces\IPlanService;
use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __construct(
        protected IPlanService $planService
    ) {}

    public function index(): View
    {
        $plans = $this->planService->listAllPlans();

        return view('home.landing', compact('plans'));
    }

    public function redirectHome()
    {
        return redirect()->route('landlord.home');
    }

    public function home(): View
    {
        $plans = Plan::query()->latest()->take(3)->get();

        return view('landlord.marketing.home', compact('plans'));
    }

    public function features(): View
    {
        return view('landlord.marketing.features');
    }

    public function pricing(): View
    {
        $plans = Plan::query()->latest()->get();

        return view('landlord.marketing.pricing', compact('plans'));
    }
}
