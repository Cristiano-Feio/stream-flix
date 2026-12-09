<?php

namespace App\Service;

use App\Entity\Subscription;
use App\Entity\UserAccount;
use App\Repository\SubscriptionRepository;
use App\Repository\SubscriptionTypeRepository;
use Doctrine\ORM\EntityManagerInterface;

class SubscriptionService
{
    public function __construct(
        private SubscriptionRepository $subscriptionRepo,
        private SubscriptionTypeRepository $typeRepo,
        private EntityManagerInterface $em
    ) {}

    public function createSubscription(UserAccount $account, int $typeId, bool $isTrial = false, float $discountPercentage = 0): Subscription
    {
        $type = $this->typeRepo->find($typeId);
        if (!$type) {
            throw new \InvalidArgumentException('Invalid subscription type');
        }

        $subscription = new Subscription();
        $subscription->setUserAccount($account);
        $subscription->setSubscriptionType($type);
        $subscription->setStartedAt(new \DateTimeImmutable());

        $days = $isTrial ? 7 : 30;
        $subscription->setExpiresAt((new \DateTimeImmutable())->modify("+{$days} days"));

        $this->em->persist($subscription);
        $this->em->flush();

        return $subscription;
    }

    public function getActiveSubscription(UserAccount $account): ?Subscription
    {
        $subscriptions = $account->getSubscription();
        foreach ($subscriptions as $sub) {
            if ($sub->getExpiresAt() > new \DateTimeImmutable()) {
                return $sub;
            }
        }
        return null;
    }

    public function hasActiveSubscription(UserAccount $account): bool
    {
        return $this->getActiveSubscription($account) !== null;
    }

    public function getAllSubscriptions(int $accountId): array
    {
        return $this->subscriptionRepo->findBy(['userAccount' => $accountId]);
    }

    public function getAllTypes(): array
    {
        $types = $this->typeRepo->findAll();
        $data = [];

        foreach ($types as $type) {
            $data[] = [
                'id' => $type->getId(),
                'type' => $type->getSubscriptionType(),
                'price' => $type->getFixedPrice()
            ];
        }

        return $data;
    }

    public function getAccountSubscriptions(UserAccount $account): array
    {
        $subscriptions = $account->getSubscription();
        $data = [];

        foreach ($subscriptions as $sub) {
            $type = $sub->getSubscriptionType();

            $data[] = [
                'id' => $sub->getId(),
                'type' => $type->getSubscriptionType(),
                'price' => $type->getFixedPrice(),
                'startDate' => $sub->getStartedAt()->format('d-m-Y'),
                'expiryDate' => $sub->getExpiresAt()->format('d-m-Y'),
                'isActive' => $sub->getExpiresAt() > new \DateTime()
            ];
        }

        return $data;
    }
}
