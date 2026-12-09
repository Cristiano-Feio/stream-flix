<?php

namespace App\Controller;

use App\Entity\Title;
use App\Service\Interface\TmdbClientInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

class ExternalRatingController extends AbstractController
{
    #[Route('/api/titles/{id}/external-ratings', name: 'app_external_rating', methods: ['GET', 'OPTIONS'])]
    public function externalRatings(
        int $id,
        Request $request,
        EntityManagerInterface $em,
        TmdbClientInterface $tmdbClient
    ): JsonResponse {
        // handle OPTIONS for CORS
        if ($request->getMethod() === 'OPTIONS') {
            return new JsonResponse([], 200);
        }

        $title = $em->getRepository(Title::class)->find($id);

        if (!$title) {
            throw new NotFoundHttpException('Title not found');
        }

        if (!$title->getTmdbId()) {
            throw new NotFoundHttpException('Title does not have a TMDB ID');
        }

        try {
            $tmdbData = $tmdbClient->fetchMovieById($title->getTmdbId());
        } catch (\Exception $e) {
            throw new HttpException(500, 'Failed to fetch external rating data: ' . $e->getMessage());
        }

        return new JsonResponse([
            'tmdbId'        => $title->getTmdbId(),
            'tmdbRating'    => $tmdbData['vote_average'] ?? null,
            'tmdbVoteCount' => $tmdbData['vote_count'] ?? null,
        ]);
    }
}
