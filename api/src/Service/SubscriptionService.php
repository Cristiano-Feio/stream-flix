<?php

namespace App\Service;

use App\Entity\UserAccount;
use Doctrine\DBAL\Connection;

/**
 * Subscriptions and prices are payment data. The API's database account has no right on the
 * subscription and subscription_type tables, so this service only uses:
 *   - vw_api_subscription_types and vw_api_account_subscriptions to read
 *   - sp_create_subscription to write
 * The Subscription and SubscriptionType entities still exist so the migrator's schema tools
 * know the tables, but the API never loads them.
 */
class SubscriptionService
{
    private const ACCOUNT_SUBSCRIPTIONS =
        'SELECT subscription_id, plan, list_price, price_to_pay, started_at, expires_at, is_active
         FROM vw_api_account_subscriptions
         WHERE account_id = ?';

    public function __construct(
        private Connection $connection,
        private StoredProcedureCaller $procedures
    ) {}

    /**
     * @throws \InvalidArgumentException when the subscription type does not exist
     */
    public function createSubscription(UserAccount $account, int $typeId, bool $isTrial = false): array
    {
        $typeExists = $this->connection->fetchOne('SELECT 1 FROM vw_api_subscription_types WHERE type_id = ?', [$typeId]);
        if (!$typeExists) {
            throw new \InvalidArgumentException('Invalid subscription type');
        }

        $row = $this->procedures->fetchRow('sp_create_subscription', [$account->getId(), $typeId, $isTrial ? 1 : 0]);

        return $this->format($row);
    }

    public function getActiveSubscription(UserAccount $account): ?array
    {
        $row = $this->connection->fetchAssociative(
            self::ACCOUNT_SUBSCRIPTIONS . ' AND is_active = 1 ORDER BY expires_at DESC LIMIT 1',
            [$account->getId()]
        );

        return $row ? $this->format($row) : null;
    }

    public function hasActiveSubscription(UserAccount $account): bool
    {
        return $this->getActiveSubscription($account) !== null;
    }

    public function getAllSubscriptions(int $accountId): array
    {
        $rows = $this->connection->fetchAllAssociative(self::ACCOUNT_SUBSCRIPTIONS . ' ORDER BY started_at', [$accountId]);

        return array_map(fn (array $row) => $this->format($row), $rows);
    }

    public function getAllTypes(): array
    {
        $rows = $this->connection->fetchAllAssociative('SELECT type_id, plan, price FROM vw_api_subscription_types ORDER BY price');

        return array_map(fn (array $row) => [
            'id' => (int) $row['type_id'],
            'type' => $row['plan'],
            'price' => (float) $row['price'],
        ], $rows);
    }

    public function getAccountSubscriptions(UserAccount $account): array
    {
        return $this->getAllSubscriptions($account->getId());
    }

    private function format(array $row): array
    {
        return [
            'id' => (int) $row['subscription_id'],
            'type' => $row['plan'],
            'price' => (float) $row['list_price'],
            'priceToPay' => (float) $row['price_to_pay'],
            'startDate' => (new \DateTimeImmutable($row['started_at']))->format('d-m-Y'),
            'expiryDate' => (new \DateTimeImmutable($row['expires_at']))->format('d-m-Y'),
            'isActive' => (bool) $row['is_active'],
        ];
    }
}
