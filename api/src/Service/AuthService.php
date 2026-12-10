<?php

namespace App\Service;

use App\Entity\Profile;
use App\Entity\UserAccount;
use App\Enum\TokenType;
use App\Repository\UserAccountRepository;
use Doctrine\ORM\EntityManagerInterface;

final class AuthService
{
    public function __construct(
        private readonly UserAccountRepository $userAccountRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly TokenService $tokenService,
        private readonly EmailService $emailService,
        private readonly StoredProcedureCaller $procedures
    ) {}

    public function registerAccount(string $email, string $password, string $dateOfBirth, ?string $profileName = null): array
    {
        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid email format');
        }

        // Validate password
        $passwordErrors = $this->validatePassword($password);
        if (!empty($passwordErrors)) {
            throw new \InvalidArgumentException('Password requirements not met: ' . implode(', ', $passwordErrors));
        }

        // Parse and validate date of birth
        try {
            $dob = new \DateTime($dateOfBirth);
            $age = $this->calculateAge($dob);
            if ($age < 18) {
                throw new \InvalidArgumentException('You must be at least 18 years old to create an account');
            }
        } catch (\Exception $e) {
            throw new \InvalidArgumentException('Invalid date of birth format. Use DD-MM-YYYY');
        }

        // Check if email already exists
        $existingUser = $this->userAccountRepository->findOneBy(['email' => $email]);
        if ($existingUser) {
            throw new \InvalidArgumentException('Email already registered');
        }

        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        // Account and default profile together, or neither.
        // The account is created by sp_register_account: the API's database account
        // cannot write user_account.password_hash itself.
        [$account, $profile] = $this->entityManager->wrapInTransaction(
            function () use ($email, $passwordHash, $profileName, $age): array {
                $accountId = (int) $this->procedures->fetchValue('sp_register_account', [$email, $passwordHash]);
                $account = $this->userAccountRepository->find($accountId);

                $profile = new Profile();
                $profile->setProfileName($profileName ?? 'Profile 1');
                $profile->setAgeCategory($this->determineAgeCategory($age));
                $profile->setAccount($account);
                $this->entityManager->persist($profile);

                return [$account, $profile];
            }
        );

        // Generate verification token
        $token = $this->tokenService->generateToken($email, TokenType::VERIFICATION, 24);

        // Send verification email
        $this->emailService->sendVerificationEmail($account->getEmail(), $token->getTokenValue());

        return [
            'account' => [
                'id' => $account->getId(),
                'email' => $account->getEmail(),
                'isVerified' => $account->isVerified()
            ],
            'profile' => [
                'id' => $profile->getId(),
                'name' => $profile->getProfileName(),
                'ageCategory' => $profile->getAgeCategory()
            ]
        ];
    }

    public function validateLogin(string $email, string $password): UserAccount
    {
        if (empty($email) || empty($password)) {
            throw new \InvalidArgumentException('Email and password are required');
        }

        // The hash of this one account, through sp_get_login_credentials: the API's database
        // account cannot SELECT user_account.password_hash.
        $credentials = $this->procedures->fetchRow('sp_get_login_credentials', [$email]);

        if (!$credentials || !password_verify($password, $credentials['password_hash'])) {
            throw new \InvalidArgumentException('Invalid credentials');
        }

        $account = $this->userAccountRepository->find((int) $credentials['account_id']);

        if ($account->isBlocked()) {
            throw new \RuntimeException('Account is blocked');
        }

        if (!$account->isVerified()) {
            throw new \RuntimeException('Please verify your email');
        }

        return $account;
    }

    public function verifyEmail(string $tokenValue): UserAccount
    {
        if (!$tokenValue) {
            throw new \InvalidArgumentException('Verification token is required');
        }

        $token = $this->tokenService->validateToken($tokenValue);
        if (!$token) {
            throw new \InvalidArgumentException('Invalid or expired verification token');
        }

        if ($token->getTokenType() !== TokenType::VERIFICATION) {
            throw new \InvalidArgumentException('Invalid token type');
        }

        $account = $token->getUserAccount();
        $account->setIsVerified(true);
        $this->tokenService->setTokenAsUsed($token);

        return $account;
    }

    public function resendVerification(string $email): bool
    {
        if (empty($email)) {
            throw new \InvalidArgumentException('Email is required');
        }

        $account = $this->userAccountRepository->findOneBy(['email' => $email]);

        // Security: Don't reveal if email exists
        if (!$account) {
            return true;
        }

        if ($account->isVerified()) {
            throw new \InvalidArgumentException('Account is already verified');
        }

        $token = $this->tokenService->generateToken($email, TokenType::VERIFICATION, 24);
        $this->emailService->sendVerificationEmail($account->getEmail(), $token->getTokenValue());

        return true;
    }

    private function validatePassword(string $password): array
    {
        $errors = [];
        if (strlen($password) < 12) $errors[] = 'Password must be at least 12 characters long';
        if (!preg_match('/[A-Z]/', $password)) $errors[] = 'Must contain uppercase letter';
        if (!preg_match('/[0-9]/', $password)) $errors[] = 'Must contain number';
        if (!preg_match('/[^A-Za-z0-9]/', $password)) $errors[] = 'Must contain special character';
        return $errors;
    }

    private function calculateAge(\DateTime $dob): int
    {
        return (new \DateTime())->diff($dob)->y;
    }

    private function determineAgeCategory(int $age): string
    {
        if ($age < 13) return 'KIDS';
        if ($age < 18) return 'TEENS';
        return 'ADULTS';
    }
}
