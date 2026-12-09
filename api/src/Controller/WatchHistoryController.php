<?php

namespace App\Controller;

use App\Service\WatchHistoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class WatchHistoryController extends AbstractController
{
    #[Route('/api/profiles/{profileId}/watch', name: 'api_watch_start', methods: ['POST'])]
    public function startWatching(
        int $profileId,
        Request $request,
        WatchHistoryService $watchHistoryService
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (empty($data['titleId'])) {
            return $this->json(['error' => 'Title ID is required'], 400);
        }

        try {
            $watchHistory = $watchHistoryService->startWatchingById($profileId, $data['titleId']);
            $profile = $watchHistory->getProfile();
            $title = $watchHistory->getTitle();

            return $this->json([
                'id' => $watchHistory->getId(),
                'profileId' => $profile->getId(),
                'title' => [
                    'id' => $title->getId(),
                    'name' => $title->getTitleName()
                ],
                'startedAt' => $watchHistory->getWatchedAt()->format('Y-m-d H:i:s'),
                'message' => 'Viewing started'
            ], 201);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 404);
        }
    }

    #[Route('/api/watch/{id}', name: 'api_watch_update', methods: ['PATCH'])]
    public function updateProgress(
        int $id,
        Request $request,
        WatchHistoryService $watchHistoryService
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        try {
            $watchHistory = $watchHistoryService->updateProgressById(
                $id,
                isset($data['position']) ? (int)$data['position'] : null,
                isset($data['finished']) ? (bool)$data['finished'] : null
            );

            return $this->json([
                'id' => $watchHistory->getId(),
                'position' => $watchHistory->getLastKnownPosition(),
                'finished' => $watchHistory->isFinished(),
                'message' => 'Progress updated'
            ]);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 404);
        }
    }

    #[Route('/api/profiles/{profileId}/history', name: 'api_watch_history', methods: ['GET'])]
    public function history(int $profileId, WatchHistoryService $watchHistoryService): JsonResponse
    {
        try {
            return $this->json($watchHistoryService->getHistoryForProfile($profileId));
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 404);
        }
    }
}
