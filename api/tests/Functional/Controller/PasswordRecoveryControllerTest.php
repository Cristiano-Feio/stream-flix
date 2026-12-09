<?php

namespace App\Tests\Functional\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class PasswordRecoveryControllerTest extends WebTestCase
{
    private $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testRequestPasswordResetWithValidEmail(): void
    {
        $this->client->request('POST', '/api/auth/password/request', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'test@example.com'
        ]));

        $this->assertResponseStatusCodeSame(200);
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('message', $responseData);
    }

    public function testRequestPasswordResetWithInvalidEmail(): void
    {
        $this->client->request('POST', '/api/auth/password/request', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'invalid-email'
        ]));

        $this->assertResponseStatusCodeSame(400);
    }

    public function testRequestPasswordResetWithMissingEmail(): void
    {
        $this->client->request('POST', '/api/auth/password/request', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([]));

        $this->assertResponseStatusCodeSame(400);
    }

    public function testVerifyTokenWithoutToken(): void
    {
        $this->client->request('GET', '/api/auth/password/verify-token');

        $this->assertResponseStatusCodeSame(400);
    }

    public function testVerifyTokenWithInvalidToken(): void
    {
        $this->client->request('GET', '/api/auth/password/verify-token?token=invalid-token-123');

        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('valid', $responseData);
        $this->assertFalse($responseData['valid']);
    }

    public function testResetPasswordWithMissingFields(): void
    {
        $this->client->request('POST', '/api/auth/password/reset', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'token' => 'some-token'
        ]));

        $this->assertResponseStatusCodeSame(400);
    }

    public function testResetPasswordWithInvalidToken(): void
    {
        $this->client->request('POST', '/api/auth/password/reset', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'token' => 'invalid-token',
            'newPassword' => 'NewStrong123!@#'
        ]));

        $this->assertResponseStatusCodeSame(400);
    }
}
