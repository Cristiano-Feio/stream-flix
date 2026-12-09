<?php

namespace App\Controller;

use App\Entity\UserAccount;
use App\Service\WatchlistService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class WatchlistController extends AbstractController
{
    #[Route('/api/profiles/{profileId}/watchlist', name: 'api_watchlist_index', methods: ['GET'])]
    public function index(int $profileId, WatchlistService $watchlistService): JsonResponse
    {
        $currentUser = $this->getAuthenticatedUser();

        try {
            return $this->json($watchlistService->getWatchlistForProfile($profileId, $currentUser));
        } catch (\RuntimeException $e) {
            return $this->json(['error' => $e->getMessage()], 403);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 404);
        }
    }

    #[Route('/api/profiles/{profileId}/watchlist', name: 'api_watchlist_add', methods: ['POST'])]
    public function add(
        int $profileId,
        Request $request,
        WatchlistService $watchlistService
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (empty($data['titleId'])) {
            return $this->json(['error' => 'Title ID is required'], 400);
        }

        try {
            $watchlist = $watchlistService->addToWatchlist($profileId, $data['titleId']);
            $title = $watchlist->getTitle();

            return $this->json([
                'id' => $watchlist->getId(),
                'title' => [
                    'id' => $title->getId(),
                    'name' => $title->getTitleName()
                ],
                'message' => 'Added to watchlist'
            ], 201);
        } catch (\InvalidArgumentException $e) {
            $statusCode = str_contains($e->getMessage(), 'already in watchlist') ? 409 : 404;
            return $this->json(['error' => $e->getMessage()], $statusCode);
        }
    }

    #[Route('/api/watchlist/{id}', name: 'api_watchlist_remove', methods: ['DELETE'])]
    public function remove(int $id, WatchlistService $watchlistService): JsonResponse
    {
        try {
            $watchlistService->removeFromWatchlist($id);
            return $this->json(['message' => 'Removed from watchlist']);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 404);
        }
    }

    private function getAuthenticatedUser(): ?UserAccount
    {
        $user = $this->getUser();

        if (!$user instanceof UserAccount) {
            return null;
        }

        return $user;
    }
}
