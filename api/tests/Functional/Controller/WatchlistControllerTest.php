<?php

namespace App\Tests\Functional\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class WatchlistControllerTest extends WebTestCase
{
    private $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testGetWatchlistWithoutAuth(): void
    {
        $this->client->request('GET', '/api/profiles/1/watchlist');

        $this->assertResponseStatusCodeSame(401);
    }

    public function testAddToWatchlistWithoutAuth(): void
    {
        $this->client->request('POST', '/api/profiles/1/watchlist', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'titleId' => 1
        ]));

        $this->assertResponseStatusCodeSame(401);
    }

    public function testAddToWatchlistWithMissingTitleId(): void
    {
        $this->client->request('POST', '/api/profiles/1/watchlist', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([]));

        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [400, 401]);
    }

    public function testRemoveFromWatchlistWithoutAuth(): void
    {
        $this->client->request('DELETE', '/api/profiles/1/watchlist/1');

        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [401, 404]);
    }
}
