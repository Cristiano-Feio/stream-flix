<?php

namespace App\Service;

use App\Entity\PasswordRecovery;
use App\Entity\Token;
use App\Entity\UserAccount;
use App\Enum\TokenType;
use App\Repository\PasswordRecoveryRepository;
use App\Repository\UserAccountRepository;
use Doctrine\ORM\EntityManagerInterface;

class PasswordRecoveryService
{
    public function __construct(
        private PasswordRecoveryRepository $passwordRecoveryRepository,
        private UserAccountRepository $userAccountRepository,
        private TokenService $tokenService,
        private EmailService $emailService,
        private EntityManagerInterface $em,
        private StoredProcedureCaller $procedures
    ) {}

    /**
     * Request password reset - creates token and sends email
     * Returns true even if email doesn't exist (security best practice)
     */
    public function requestPasswordReset(string $email): bool
    {
        $user = $this->userAccountRepository->findOneBy(['email' => $email]);

        if (!$user) {
            // Don't reveal if email exists - return true anyway
            return true;
        }

        // Generate 1-hour expiry token
        $token = $this->tokenService->generateToken($email, TokenType::RECOVERY, 1);

        // Create recovery record
        $recovery = new PasswordRecovery();
        $recovery->setUserAccount($user);
        $recovery->setRecoveryToken($token->getTokenValue());
        $recovery->setRequestedAt(new \DateTimeImmutable());
        $recovery->setExpiredAt($token->getExpiresAt());
        $recovery->setIsUsed(false);

        $this->em->persist($recovery);
        $this->em->flush();

        // Send reset email
        $resetUrl = $_ENV['FRONTEND_URL'] . '/reset-password?token=' . $token->getTokenValue();
        $this->emailService->sendPasswordResetEmail($email, $resetUrl);

        return true;
    }

    /**
     * Validate reset token and return recovery record
     */
    public function validateResetToken(string $tokenValue): ?PasswordRecovery
    {
        // Validate token first
        $token = $this->tokenService->validateToken($tokenValue);

        if (!$token || $token->getTokenType() !== TokenType::RECOVERY) {
            return null;
        }

        // Check recovery record
        $recovery = $this->passwordRecoveryRepository->findOneBy([
            'recovery_token' => $tokenValue
        ]);

        if (!$recovery || $recovery->isUsed()) {
            return null;
        }

        // Check expiration
        if ($recovery->getExpiredAt() < new \DateTimeImmutable()) {
            return null;
        }

        return $recovery;
    }

    /**
     * Reset password using validated token
     * @throws \InvalidArgumentException if password is weak
     */
    public function resetPassword(string $tokenValue, string $newPassword): bool
    {
        $recovery = $this->validateResetToken($tokenValue);

        if (!$recovery) {
            return false;
        }

        // Validate password strength
        $errors = $this->validatePasswordStrength($newPassword);
        if (!empty($errors)) {
            throw new \InvalidArgumentException(
                'Password requirements not met: ' . implode(', ', $errors)
            );
        }

        $user = $recovery->getUserAccount();
        $newHash = password_hash($newPassword, PASSWORD_BCRYPT);

        // New password and "token used" together, or neither: a token must never stay usable
        // after the password changed, and must not be spent if the change failed.
        $this->em->wrapInTransaction(function () use ($user, $newHash, $recovery, $tokenValue): void {
            // Through the procedure: the API's database account cannot write password_hash itself.
            $this->procedures->execute('sp_set_account_password', [$user->getId(), $newHash]);

            $recovery->setIsUsed(true);

            $token = $this->em->getRepository(Token::class)->findOneBy([
                'tokenValue' => $tokenValue
            ]);
            if ($token) {
                $this->tokenService->setTokenAsUsed($token);
            }
        });

        return true;
    }

    /**
     * Validate password strength
     * Returns array of error messages (empty if valid)
     */
    public function validatePasswordStrength(string $password): array
    {
        $errors = [];

        if (strlen($password) < 12) {
            $errors[] = 'At least 12 characters';
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'One uppercase letter';
        }
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'One number';
        }
        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            $errors[] = 'One special character';
        }

        return $errors;
    }

    /**
     * Check if token is valid (for frontend to check before showing reset form)
     */
    public function isTokenValid(string $tokenValue): array
    {
        $recovery = $this->validateResetToken($tokenValue);

        if (!$recovery) {
            return [
                'valid' => false,
                'message' => 'Invalid or expired token'
            ];
        }

        return [
            'valid' => true,
            'email' => $recovery->getUserAccount()->getEmail(),
            'expiresAt' => $recovery->getExpiredAt()->format('Y-m-d H:i:s')
        ];
    }

    /**
     * Cleanup expired recovery requests (run via cron job)
     * Returns count of deleted records
     */
    public function cleanupExpiredRequests(): int
    {
        $qb = $this->passwordRecoveryRepository->createQueryBuilder('pr');
        $qb->where('pr.expiredAt < :now')
            ->andWhere('pr.isUsed = false')
            ->setParameter('now', new \DateTimeImmutable());

        $expiredRecoveries = $qb->getQuery()->getResult();
        $count = count($expiredRecoveries);

        foreach ($expiredRecoveries as $recovery) {
            $this->em->remove($recovery);
        }

        $this->em->flush();

        return $count;
    }
}
