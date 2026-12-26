<?php

namespace App\Http\Controllers\Landlord\Home;

use App\Domain\Landlord\Dashboard\Web\Plan\Services\Interfaces\IPlanService;
use App\Domain\Shared\Suppliers\Providers\TMDB\TmdbImageUrl;
use App\Http\Controllers\Controller;
use App\Models\Movie;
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
        return redirect()->route('landing');
    }

    public function home(): View
    {
        $plans = Plan::query()->latest()->take(3)->get();
        $featuredMovies = $this->featuredMovies();

        return view('landlord.marketing.home', compact('plans', 'featuredMovies'));
    }

    public function features(): View
    {
        $featuredMovies = $this->featuredMovies();

        return view('landlord.marketing.features', compact('featuredMovies'));
    }

    public function pricing(): View
    {
        $plans = Plan::query()->latest()->get();
        $featuredMovies = $this->featuredMovies();

        return view('landlord.marketing.pricing', compact('plans', 'featuredMovies'));
    }

    private function featuredMovies()
    {
        return Movie::query()
            ->whereNotNull('poster_path')
            ->latest('release_date')
            ->take(6)
            ->get()
            ->map(fn (Movie $movie) => [
                'title' => $movie->title,
                'poster' => TmdbImageUrl::poster($movie->poster_path),
                'backdrop' => TmdbImageUrl::backdrop($movie->backdrop_path),
            ]);
    }
}
