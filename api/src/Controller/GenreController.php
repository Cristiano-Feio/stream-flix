<?php

namespace App\Controller;

use App\Repository\GenreRepository;
use App\Repository\TitleRepository;
use App\Service\TitleService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class GenreController extends AbstractController
{
    // GET all genres
    #[Route('/api/genres', name: 'api_genres_index', methods: ['GET'])]
    public function index(GenreRepository $repo): JsonResponse
    {
        $genres = $repo->findAll();
        $data = [];

        foreach ($genres as $genre) {
            $data[] = [
                'id' => $genre->getId(),
                'name' => $genre->getName()
            ];
        }

        return $this->json($data);
    }

    // GET titles by genre
    #[Route('/api/genres/{id}/titles', name: 'api_genres_titles', methods: ['GET'])]
    public function titlesByGenre(int $id, GenreRepository $genreRepo, TitleRepository $titleRepo, TitleService $titleService): JsonResponse
    {
        $genre = $genreRepo->find($id);

        if (!$genre) {
            return $this->json(['error' => 'Genre not found'], 404);
        }

        $titles = $titleRepo->findBy(['genre' => $genre]);
        $data = array_map(
            fn($title) => $titleService->serializeTitle($title),
            $titles
        );

        return $this->json([
            'genre' => [
                'id' => $genre->getId(),
                'name' => $genre->getName()
            ],
            'titles' => $data,
            'count' => count($data)
        ]);
    }
}
