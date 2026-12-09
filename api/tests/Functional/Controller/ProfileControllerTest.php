<?php

namespace App\Tests\Functional\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ProfileControllerTest extends WebTestCase
{
    private $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testGetProfilesWithoutAuth(): void
    {
        $this->client->request('GET', '/api/accounts/1/profiles');

        $this->assertResponseStatusCodeSame(401);
    }

    public function testCreateProfileWithoutAuth(): void
    {
        $this->client->request('POST', '/api/accounts/1/profiles', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'profileName' => 'Test Profile',
            'ageCategory' => 'ADULTS'
        ]));

        $this->assertResponseStatusCodeSame(401);
    }

    public function testCreateProfileWithMissingFields(): void
    {
        $this->client->request('POST', '/api/accounts/1/profiles', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'profileName' => ''
        ]));

        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [400, 401]);
    }

    public function testUpdateProfileWithoutAuth(): void
    {
        $this->client->request('PATCH', '/api/profiles/1', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'profileName' => 'Updated Name'
        ]));

        $this->assertResponseStatusCodeSame(401);
    }

    public function testDeleteProfileWithoutAuth(): void
    {
        $this->client->request('DELETE', '/api/profiles/1');

        $this->assertResponseStatusCodeSame(401);
    }

    public function testGetProfilesForNonExistentAccount(): void
    {
        $this->client->request('GET', '/api/accounts/999999/profiles');

        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [401, 404]);
    }
}
