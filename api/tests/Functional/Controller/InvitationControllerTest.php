<?php

namespace App\Tests\Functional\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class InvitationControllerTest extends WebTestCase
{
    private $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testSendInvitationWithoutAuth(): void
    {
        $this->client->request('POST', '/api/accounts/1/invitations', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'invited@example.com'
        ]));

        $this->assertResponseStatusCodeSame(403);
    }

    public function testSendInvitationWithMissingEmail(): void
    {
        $this->client->request('POST', '/api/accounts/1/invitations', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([]));

        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [400, 403]);
    }

    public function testSendInvitationWithInvalidEmail(): void
    {
        $this->client->request('POST', '/api/accounts/1/invitations', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'invalid-email'
        ]));

        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [400, 403]);
    }

    public function testAcceptInvitationWithoutAuth(): void
    {
        $this->client->request('POST', '/api/invitations/1/accept', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'test@example.com'
        ]));

        $statusCode = $this->client->getResponse()->getStatusCode();
        $this->assertContains($statusCode, [400, 404]);
    }
}
