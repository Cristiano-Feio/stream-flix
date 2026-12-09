<?php

namespace App\Service;

use App\Service\Interface\TmdbClientInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class TmdbClient implements TmdbClientInterface
{
    private HttpClientInterface $httpClient;
    private string $apiKey;
    private string $baseUrl = 'https://api.themoviedb.org/3';

    public function __construct(HttpClientInterface $httpClient, string $tmdbApiKey)
    {
        $this->httpClient = $httpClient;
        $this->apiKey = $tmdbApiKey;
    }

    /**
     * Get movie OR series details (unified method)
     */
    public function getTitleDetails(int $tmdbId, string $type = 'film'): array
    {
        $endpoint = ($type === 'film' || $type === 'FILM') ? 'movie' : 'tv';

        $response = $this->httpClient->request(
            'GET',
            $this->baseUrl . '/' . $endpoint . '/' . $tmdbId,
            [
                'query' => [
                    'api_key'  => $this->apiKey,
                    'language' => 'en-US',
                ],
            ]
        );

        $data = $response->toArray();

        // Normalize response for both types
        return [
            'tmdbId' => $tmdbId,
            'title' => $data['title'] ?? $data['name'] ?? 'Unknown',
            'overview' => $data['overview'] ?? '',
            'rating' => $data['vote_average'] ?? 0,
            'releaseDate' => $data['release_date'] ?? $data['first_air_date'] ?? null,
            'posterPath' => isset($data['poster_path'])
                ? 'https://image.tmdb.org/t/p/w500' . $data['poster_path']
                : null,
            'popularity' => $data['popularity'] ?? 0,
            'runtime' => $data['runtime'] ?? $data['episode_run_time'][0] ?? null
        ];
    }

    /**
     * Legacy method for backwards compatibility
     */
    public function getMovieDetails(int $tmdbId): array
    {
        return $this->getTitleDetails($tmdbId, 'film');
    }

    // fetch movie by id for external ratings
    public function fetchMovieById(int $tmdbId): array
    {
        $response = $this->httpClient->request(
            'GET',
            $this->baseUrl . '/movie/' . $tmdbId,
            [
                'query' => [
                    'api_key'  => $this->apiKey,
                    'language' => 'en-US',
                ],
            ]
        );

        return $response->toArray();
    }
}
