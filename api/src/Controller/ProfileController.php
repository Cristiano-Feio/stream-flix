<?php

namespace App\Controller;

use App\Entity\UserAccount;
use App\Repository\UserAccountRepository;
use App\Service\ProfileService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class ProfileController extends AbstractController
{
    #[Route('/api/accounts/{accountId}/profiles', name: 'api_profiles_index', methods: ['GET'])]
    public function index(int $accountId, UserAccountRepository $accountRepo, ProfileService $profileService): JsonResponse
    {
        $currentUser = $this->getAuthenticatedUser();

        if (!$currentUser || $currentUser->getId() !== $accountId) {
            return $this->json(['error' => 'Unauthorized. You can only access your own profiles.'], 403);
        }

        $account = $accountRepo->find($accountId);
        if (!$account) {
            return $this->json(['error' => 'Account not found'], 404);
        }

        $data = $profileService->getProfilesByAccount($account);

        return $this->json($data);
    }

    #[Route('/api/accounts/{accountId}/profiles', name: 'api_profiles_create', methods: ['POST'])]
    public function create(
        int $accountId,
        Request $request,
        UserAccountRepository $accountRepo,
        ProfileService $profileService
    ): JsonResponse {
        $currentUser = $this->getAuthenticatedUser();

        if (!$currentUser || $currentUser->getId() !== $accountId) {
            return $this->json(['error' => 'Unauthorized'], 403);
        }

        $account = $accountRepo->find($accountId);
        if (!$account) {
            return $this->json(['error' => 'Account not found'], 404);
        }

        $data = json_decode($request->getContent(), true);

        try {
            $profile = $profileService->createProfile($account, $data);

            return $this->json([
                'id' => $profile->getId(),
                'name' => $profile->getProfileName(),
                'ageCategory' => $profile->getAgeCategory(),
                'message' => 'Profile created successfully'
            ], 201);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }

    #[Route('/api/profiles/{id}', name: 'api_profiles_update', methods: ['PATCH'])]
    public function update(
        int $id,
        Request $request,
        ProfileService $profileService
    ): JsonResponse {
        $profile = $profileService->findById($id);

        if (!$profile) {
            return $this->json(['error' => 'Profile not found'], 404);
        }

        $currentUser = $this->getAuthenticatedUser();

        if (!$currentUser || !$profileService->verifyOwnership($profile, $currentUser)) {
            return $this->json(['error' => 'Unauthorized'], 403);
        }

        $data = json_decode($request->getContent(), true);

        try {
            $profile = $profileService->updateProfile($profile, $data);

            return $this->json([
                'id' => $profile->getId(),
                'name' => $profile->getProfileName(),
                'ageCategory' => $profile->getAgeCategory(),
                'message' => 'Profile updated successfully'
            ]);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }

    #[Route('/api/profiles/{id}', name: 'api_profiles_delete', methods: ['DELETE'])]
    public function delete(int $id, ProfileService $profileService): JsonResponse
    {
        $profile = $profileService->findById($id);

        if (!$profile) {
            return $this->json(['error' => 'Profile not found'], 404);
        }

        $currentUser = $this->getAuthenticatedUser();

        if (!$currentUser || !$profileService->verifyOwnership($profile, $currentUser)) {
            return $this->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $profileService->deleteProfile($profile);
            return $this->json(['message' => 'Profile deleted successfully']);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 400);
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
