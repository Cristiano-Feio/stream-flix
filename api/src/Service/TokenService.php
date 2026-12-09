<?php

namespace App\Service;

use App\Entity\Token;
use App\Entity\UserAccount;
use App\Enum\TokenType;
use Doctrine\ORM\EntityManagerInterface;

class TokenService
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}

    public function generateToken(string $email, TokenType $tokenType, int $expiryHours = 24): Token
    {
        // Find the user account
        $userRepo = $this->em->getRepository(UserAccount::class);
        $account = $userRepo->findOneBy(['email' => $email]);

        if (!$account) {
            throw new \InvalidArgumentException('User account not found');
        }

        // Generate secure random token
        $tokenValue = bin2hex(random_bytes(32));

        $token = new Token();
        $token->setTokenValue($tokenValue);
        $token->setTokenType($tokenType);
        $token->setIssuedAt(new \DateTimeImmutable());
        $token->setExpiresAt((new \DateTimeImmutable())->modify("+{$expiryHours} hours"));
        $token->setIsUsed(false);
        $token->setUserAccount($account);

        $this->em->persist($token);
        $this->em->flush();

        return $token;
    }

    /**
     * Validate a token by its value
     * Returns the Token entity if valid, null otherwise
     */
    public function validateToken(string $tokenValue): ?Token
    {
        $tokenRepo = $this->em->getRepository(Token::class);
        $token = $tokenRepo->findOneBy(['tokenValue' => $tokenValue]);

        if (!$token) {
            return null;
        }

        // Check if valid
        if (!$this->isTokenValid($token)) {
            return null;
        }

        return $token;
    }

    /**
     * Check if a token is valid (not used, not expired)
     */
    public function isTokenValid(Token $token): bool
    {
        if ($token->isUsed()) {
            return false;
        }

        if ($token->getExpiresAt() < new \DateTimeImmutable()) {
            return false;
        }

        return true;
    }

    /**
     * Mark a token as used
     */
    public function setTokenAsUsed(Token $token): void
    {
        $token->setIsUsed(true);
        $this->em->flush();
    }

    /**
     * Get token by value
     */
    public function getTokenByValue(string $tokenValue): ?Token
    {
        $tokenRepo = $this->em->getRepository(Token::class);
        return $tokenRepo->findOneBy(['tokenValue' => $tokenValue]);
    }
}
