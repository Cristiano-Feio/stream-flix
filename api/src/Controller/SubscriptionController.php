<?php

namespace App\Controller;

use App\Entity\UserAccount;
use App\Repository\UserAccountRepository;
use App\Service\SubscriptionService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class SubscriptionController extends AbstractController
{
    #[Route('/api/subscriptions/types', name: 'api_subscription_types', methods: ['GET'])]
    public function types(SubscriptionService $subscriptionService): JsonResponse
    {
        return $this->json($subscriptionService->getAllTypes());
    }

    #[Route('/api/accounts/{accountId}/subscriptions', name: 'api_subscriptions_create', methods: ['POST'])]
    public function create(
        int $accountId,
        Request $request,
        UserAccountRepository $accountRepo,
        SubscriptionService $subscriptionService
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        if (empty($data['typeId'])) {
            return $this->json(['error' => 'Subscription type ID is required'], 400);
        }

        $currentUser = $this->getAuthenticatedUser();

        if (!$currentUser || $currentUser->getId() !== $accountId) {
            return $this->json(['error' => 'Unauthorized'], 403);
        }

        $account = $accountRepo->find($accountId);
        if (!$account) {
            return $this->json(['error' => 'Account not found'], 404);
        }

        try {
            $isTrial = $data['trial'] ?? true;
            $subscription = $subscriptionService->createSubscription($account, $data['typeId'], $isTrial);
            $type = $subscription->getSubscriptionType();

            return $this->json([
                'id' => $subscription->getId(),
                'type' => $type->getSubscriptionType(),
                'price' => $type->getFixedPrice(),
                'startDate' => $subscription->getStartedAt()->format('d-m-Y'),
                'expiryDate' => $subscription->getExpiresAt()->format('d-m-Y'),
                'isTrial' => $isTrial,
                'message' => 'Subscription created successfully'
            ], 201);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 404);
        }
    }

    #[Route('/api/accounts/{accountId}/subscriptions', name: 'api_subscriptions_index', methods: ['GET'])]
    public function index(int $accountId, UserAccountRepository $accountRepo, SubscriptionService $subscriptionService): JsonResponse {
        $currentUser = $this->getAuthenticatedUser();

        if (!$currentUser || $currentUser->getId() !== $accountId) {
            return $this->json(['error' => 'Unauthorized'], 403);
        }

        $account = $accountRepo->find($accountId);
        if (!$account) {
            return $this->json(['error' => 'Account not found'], 404);
        }

        return $this->json($subscriptionService->getAccountSubscriptions($account));
    }

    private function getAuthenticatedUser(): ?UserAccount {
        $user = $this->getUser();

        if (!$user instanceof UserAccount) {
            return null;
        }

        return $user;
    }
}
