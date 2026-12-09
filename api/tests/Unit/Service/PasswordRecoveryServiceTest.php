<?php

namespace App\Tests\Unit\Service;

use App\Service\PasswordRecoveryService;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class PasswordRecoveryServiceTest extends KernelTestCase
{
    private PasswordRecoveryService $service;

    protected function setUp(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $this->service = $container->get(PasswordRecoveryService::class);
    }

    public function testValidatePasswordStrengthWithWeakPassword(): void
    {
        $errors = $this->service->validatePasswordStrength('weak');

        $this->assertNotEmpty($errors);
        $this->assertContains('At least 12 characters', $errors);
    }

    public function testValidatePasswordStrengthWithNoUppercase(): void
    {
        $errors = $this->service->validatePasswordStrength('lowercase123!@#');

        $this->assertContains('One uppercase letter', $errors);
    }

    public function testValidatePasswordStrengthWithNoNumber(): void
    {
        $errors = $this->service->validatePasswordStrength('NoNumbers!@#Test');

        $this->assertContains('One number', $errors);
    }

    public function testValidatePasswordStrengthWithNoSpecialChar(): void
    {
        $errors = $this->service->validatePasswordStrength('NoSpecialChar123');

        $this->assertContains('One special character', $errors);
    }

    public function testValidatePasswordStrengthWithStrongPassword(): void
    {
        $errors = $this->service->validatePasswordStrength('StrongP@ssw0rd123');

        $this->assertEmpty($errors);
    }

    public function testRequestPasswordResetReturnsTrue(): void
    {
        $result = $this->service->requestPasswordReset('nonexistent@example.com');

        // Should return true even for non-existent email (security feature)
        $this->assertTrue($result);
    }
}
