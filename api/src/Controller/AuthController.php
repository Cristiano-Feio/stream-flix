<?php

namespace App\Controller;

use App\Service\AuthService;
use App\Entity\UserAccount;
use App\Trait\ValidationTrait;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class AuthController extends AbstractController
{
    use ValidationTrait;

    #[Route('/api/auth/register', name: 'api_auth_register', methods: ['POST'])]
    public function registerAccount(Request $request, AuthService $authService): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $requiredFields = ['email', 'password', 'dateOfBirth'];
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                return $this->json(['error' => ucfirst($field) . ' is required'], 400);
            }
        }

        try {
            $result = $authService->registerAccount(
                $data['email'],
                $data['password'],
                $data['dateOfBirth'],
                $data['profileName'] ?? null
            );

            return $this->json([
                'account' => $result['account'],
                'profile' => $result['profile'],
                'message' => 'Account created successfully. Check your email.',
                'verificationRequired' => true
            ], 201);
        } catch (\InvalidArgumentException $e) {
            $statusCode = str_contains($e->getMessage(), 'already registered') ? 409 : 400;
            return $this->json(['error' => $e->getMessage()], $statusCode);
        }
    }

    #[Route('/api/auth/login', name: 'api_auth_login', methods: ['POST'])]
    public function login(Request $request, AuthService $authService, JWTTokenManagerInterface $jwtManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        try {
            $account = $authService->validateLogin(
                $data['email'] ?? '',
                $data['password'] ?? ''
            );

            $token = $jwtManager->create($account);

            return $this->json([
                'user' => [
                    'id' => $account->getId(),
                    'email' => $account->getEmail()
                ],
                'token' => $token,
                'expiresIn' => 3600
            ]);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 401);
        } catch (\RuntimeException $e) {
            $response = ['error' => $e->getMessage()];
            if (str_contains($e->getMessage(), 'verify')) {
                $response['needsVerification'] = true;
            }
            return $this->json($response, 403);
        }
    }

    #[Route('/api/auth/verify', name: 'api_auth_verify', methods: ['GET'])]
    public function verifyEmail(Request $request, AuthService $authService): JsonResponse
    {
        $tokenValue = $request->query->get('token');

        try {
            $authService->verifyEmail($tokenValue);
            return $this->json([
                'message' => 'Email verified successfully! You can now log in.',
                'verified' => true
            ]);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }

    #[Route('/api/auth/resend-verification', name: 'api_auth_resend_verification', methods: ['POST'])]
    public function resendVerification(Request $request, AuthService $authService): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        try {
            $authService->resendVerification($data['email'] ?? '');
            return $this->json(['message' => 'Verification email sent'], 200);
        } catch (\InvalidArgumentException $e) {
            if (str_contains($e->getMessage(), 'already verified')) {
                return $this->json(['error' => $e->getMessage()], 400);
            }
            return $this->json(['message' => 'If the email exists, a verification link has been sent'], 200);
        }
    }

    #[Route('/api/auth/refresh', methods: ['POST'])]
    public function refresh(Request $request, JWTTokenManagerInterface $jwt): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof UserAccount) {
            return $this->json(['error' => 'Invalid token'], 401);
        }
        return $this->json(['token' => $jwt->create($user), 'expiresIn' => 3600], 200);
    }
}
