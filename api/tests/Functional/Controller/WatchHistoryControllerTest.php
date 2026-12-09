<?php

namespace App\Tests\Functional\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class WatchHistoryControllerTest extends WebTestCase
{
    private $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testStartWatchingWithoutAuth(): void
    {
        $this->client->request('POST', '/api/profiles/1/watch', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'titleId' => 1
        ]));

        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [401, 404]);
    }

    public function testStartWatchingWithMissingTitleId(): void
    {
        $this->client->request('POST', '/api/profiles/1/watch', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([]));

        $this->assertResponseStatusCodeSame(400);
    }

    public function testUpdateProgressWithoutAuth(): void
    {
        $this->client->request('PATCH', '/api/watch/1', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'position' => 100
        ]));

        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [401, 404]);
    }

    public function testGetHistoryWithoutAuth(): void
    {
        $this->client->request('GET', '/api/profiles/1/history');

        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [401, 404]);
    }
}
