<?php

namespace App\Controller;

use App\Repository\UserAccountRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;

final class UserAccountController extends AbstractController {
    #[Route('/api/me', name: 'api_me', methods: ['GET'])]
    public function me(): JsonResponse
    {
        $user = $this->getUser(); // Returns the logged-in UserAccount from JWT token

        if (!$user instanceof \App\Entity\UserAccount) {
            return $this->json(['error' => 'Not authenticated'], 401);
        }

        return $this->json([
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'isVerified' => $user->isVerified(),
            'isBlocked' => $user->isBlocked(),
            'profiles' => array_map(fn($p) => [
                'id' => $p->getId(),
                'name' => $p->getProfileName(),
                'ageCategory' => $p->getAgeCategory()
            ], $user->getProfiles()->toArray())
        ]);
    }

    // this function is to GET all accounts
    #[Route('/api/accounts', name: 'app_user_accounts', methods: ['GET'])]
    public function getAllAccounts(UserAccountRepository $repo): JsonResponse {
        $accounts = $repo->findAll();

        $data = [];
        foreach ($accounts as $account) {
            $data[] = [
                'id' => $account->getId(),
                'email' => $account->getEmail(),
                'isVerified' => $account->isVerified(),
                'isBlocked' => $account->isBlocked(),
            ];
        }

        return $this->json($data);
    }

    // function to GET a single account given its ID
    #[Route('/api/accounts/{id}', name: 'api_single_account', methods: ['GET'])]
    public function getAccountById(int $id, UserAccountRepository $repo): JsonResponse {
        $account = $repo->find($id);

        if (!$account) {
            return $this->json(['error' => 'Account not found.'], 404);
        }

        return $this->json([
            'id' => $account->getId(),
            'email' => $account->getEmail(),
            'isVerified' => $account->isVerified(),
            'isBlocked' => $account->isBlocked()
        ]);
    }

    // PATCH - Block/Unblock account
    #[Route('/api/accounts/{id}/block', name: 'api_block_account', methods: ['PATCH'])]
    public function toggleBlock(int $id, UserAccountRepository $repo, EntityManagerInterface $em): JsonResponse {
        $account = $repo->find($id);

        if (!$account) {
            return $this->json(['error' => 'Account not found'], 404);
        }

        // toggle blocked status
        $account->setIsBlocked(!$account->isBlocked());
        $em->flush();

        return $this->json([
            'id' => $account->getId(),
            'email' => $account->getEmail(),
            'isBlocked' => $account->isBlocked(),
            'message' => $account->isBlocked() ? 'Account blocked' : 'Account unblocked'
        ]);
    }
}
