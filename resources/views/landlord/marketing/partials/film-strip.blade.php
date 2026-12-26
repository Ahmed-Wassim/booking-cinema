@if ($featuredMovies->isNotEmpty())
    <section class="film-strip" aria-label="Films in the catalog">
        @foreach ($featuredMovies as $movie)
            <figure class="film-still">
                <img src="{{ $movie['poster'] }}" alt="{{ $movie['title'] }} poster" loading="lazy">
                <figcaption>{{ $movie['title'] }}</figcaption>
            </figure>
        @endforeach
    </section>
@endif
