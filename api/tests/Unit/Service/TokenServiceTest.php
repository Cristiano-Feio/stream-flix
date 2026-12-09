<?php

namespace App\Tests\Unit\Service;

use App\Service\TokenService;
use App\Enum\TokenType;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class TokenServiceTest extends KernelTestCase
{
    private TokenService $service;

    protected function setUp(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $this->service = $container->get(TokenService::class);
    }

    public function testGenerateTokenCreatesToken(): void
    {
        $token = $this->service->generateToken('test@example.com', TokenType::VERIFICATION, 1);

        $this->assertNotNull($token);
        $this->assertNotEmpty($token->getTokenValue());
        $this->assertEquals(TokenType::VERIFICATION, $token->getTokenType());
    }

    public function testGenerateTokenSetsExpiryTime(): void
    {
        $token = $this->service->generateToken('test@example.com', TokenType::RECOVERY, 1);

        $this->assertNotNull($token->getExpiresAt());
        $this->assertGreaterThan(new \DateTimeImmutable(), $token->getExpiresAt());
    }

    public function testValidateTokenWithInvalidToken(): void
    {
        $result = $this->service->validateToken('invalid-token-12345');

        $this->assertNull($result);
    }
}
