<?php

namespace App\Service\Interface;

/**
 * Contract for fetching title information from the external TMDB API.
 * Controllers depend on this interface, not on the concrete client,
 * so the client can be swapped or mocked in tests.
 */
interface TmdbClientInterface
{
    public function getTitleDetails(int $tmdbId, string $type = 'film'): array;

    public function getMovieDetails(int $tmdbId): array;

    public function fetchMovieById(int $tmdbId): array;
}
