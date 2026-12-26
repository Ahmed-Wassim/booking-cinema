<?php

declare(strict_types=1);

namespace App\Http\Resources\Tenant\Home;

use App\Domain\Shared\Suppliers\Providers\TMDB\TmdbImageUrl;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicMovieResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $movie = $this->landlordMovie();

        return [
            'id'           => $this->id,
            'title'        => $this->title,
            'poster'       => $this->poster,
            'backdrop'     => TmdbImageUrl::backdrop($movie?->backdrop_path),
            'overview'     => $movie?->overview,
            'release_date' => $movie?->release_date?->toDateString(),
            'language'     => $movie?->language,
            'genres'       => $movie?->genres?->pluck('name')->all() ?? [],
            'runtime'      => $this->runtime,
            'status'       => $this->status,
            'created_at'   => $this->created_at,
        ];
    }
}
