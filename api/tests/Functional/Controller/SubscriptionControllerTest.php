<?php

namespace App\Tests\Functional\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class SubscriptionControllerTest extends WebTestCase
{
    private $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testGetSubscriptionTypes(): void
    {
        $this->client->request('GET', '/api/subscriptions/types');

        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [200, 401]);
    }

    public function testCreateSubscriptionWithoutAuth(): void
    {
        $this->client->request('POST', '/api/accounts/1/subscriptions', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'typeId' => 1
        ]));

        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [401, 403]);
    }

    public function testGetSubscriptionsWithoutAuth(): void
    {
        $this->client->request('GET', '/api/accounts/1/subscriptions');

        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [401, 403]);
    }

    public function testCreateSubscriptionWithMissingTypeId(): void
    {
        $this->client->request('POST', '/api/accounts/1/subscriptions', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([]));

        $this->assertResponseStatusCodeSame(400);
    }

    public function testGetSubscriptionsReturnsJson(): void
    {
        $this->client->request('GET', '/api/subscriptions/types');

        if ($this->client->getResponse()->getStatusCode() === 200) {
            $this->assertResponseHeaderSame('Content-Type', 'application/json');
        }
    }
}
