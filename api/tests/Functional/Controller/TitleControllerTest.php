<?php

namespace App\Tests\Functional\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class TitleControllerTest extends WebTestCase
{
    private $client;
    private $token;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->token = $this->authenticate();
    }

    private function authenticate(): ?string
    {
        // Register and login
        $email = 'testuser' . time() . '@example.com';

        $this->client->request('POST', '/api/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => $email,
            'password' => 'Test123!@#Strong'
        ]));

        // Note: Adjust based on your actual login endpoint
        // If you need to login separately, add that logic here
        $response = json_decode($this->client->getResponse()->getContent(), true);
        return $response['token'] ?? null;
    }

    public function testGetAllTitlesWithoutAuth(): void
    {
        $this->client->request('GET', '/api/titles');

        // Should return 401 if protected, or 200 if public
        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [200, 401]);
    }

    public function testGetAllTitlesReturnsJson(): void
    {
        $this->client->request('GET', '/api/titles');

        $this->assertResponseHeaderSame('Content-Type', 'application/json');
    }

    public function testGetAllTitlesReturnsArray(): void
    {
        $this->client->request('GET', '/api/titles');

        $content = $this->client->getResponse()->getContent();
        $data = json_decode($content, true);

        $this->assertIsArray($data);
    }

    public function testGetTitleByIdNotFound(): void
    {
        $this->client->request('GET', '/api/titles/999999');

        $this->assertResponseStatusCodeSame(404);
    }

    public function testGetTitleByInvalidId(): void
    {
        $this->client->request('GET', '/api/titles/0');

        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [400, 404]);
    }

    public function testCreateTitleWithoutRequiredFields(): void
    {
        $headers = [];
        if ($this->token) {
            $headers['HTTP_AUTHORIZATION'] = 'Bearer ' . $this->token;
        }

        $this->client->request('POST', '/api/titles', [], [], array_merge([
            'CONTENT_TYPE' => 'application/json',
        ], $headers), json_encode([
            'name' => 'Test Title'
            // Missing required fields
        ]));

        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [400, 401]);
    }

    public function testGetTitlesWithGenreFilter(): void
    {
        $this->client->request('GET', '/api/titles?genre=1');

        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [200, 401]);
    }

    public function testGetTitlesWithTypeFilter(): void
    {
        $this->client->request('GET', '/api/titles?type=FILM');

        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [200, 401]);
    }
}
