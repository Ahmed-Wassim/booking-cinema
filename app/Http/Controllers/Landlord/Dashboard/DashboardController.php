<?php

namespace App\Http\Controllers\Landlord\Dashboard;

use App\Domain\Shared\Suppliers\Providers\TMDB\TmdbImageUrl;
use App\Http\Controllers\Controller;
use App\Models\Movie;

class DashboardController extends Controller
{
    public function index()
    {
        $featuredMovies = Movie::query()
            ->whereNotNull('poster_path')
            ->latest('release_date')
            ->take(5)
            ->get()
            ->map(fn (Movie $movie) => [
                'title' => $movie->title,
                'poster' => TmdbImageUrl::poster($movie->poster_path),
            ]);

        return view('landlord.dashboard.index', compact('featuredMovies'));
    }
}
