<?php

namespace App\Controller;

use App\Service\PasswordRecoveryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class PasswordRecoveryController extends AbstractController
{
    public function __construct(
        private PasswordRecoveryService $passwordRecoveryService
    ) {}

    /**
     * Request password reset
     * POST /api/auth/password/request
     * Body: { "email": "user@example.com" }
     */
    #[Route('/api/auth/password/request', name: 'api_password_request', methods: ['POST'])]
    public function requestReset(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        // Validate input
        if (empty($data['email'])) {
            return $this->json([
                'error' => 'Email is required'
            ], 400);
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return $this->json([
                'error' => 'Invalid email format'
            ], 400);
        }

        // Request reset (always returns true for security)
        $this->passwordRecoveryService->requestPasswordReset($data['email']);

        return $this->json([
            'message' => 'If the email exists, a password reset link has been sent'
        ], 200);
    }

    /**
     * Verify reset token (frontend checks before showing form)
     * GET /api/auth/password/verify-token?token=xxx
     */
    #[Route('/api/auth/password/verify-token', name: 'api_password_verify_token', methods: ['GET'])]
    public function verifyToken(Request $request): JsonResponse
    {
        $tokenValue = $request->query->get('token');

        if (!$tokenValue) {
            return $this->json([
                'error' => 'Token is required'
            ], 400);
        }

        $result = $this->passwordRecoveryService->isTokenValid($tokenValue);

        return $this->json($result, 200);
    }

    /**
     * Reset password
     * POST /api/auth/password/reset
     * Body: { "token": "xxx", "newPassword": "xxx" }
     */
    #[Route('/api/auth/password/reset', name: 'api_password_reset', methods: ['POST'])]
    public function resetPassword(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        // Validate input
        if (empty($data['token']) || empty($data['newPassword'])) {
            return $this->json([
                'error' => 'Token and new password are required'
            ], 400);
        }

        try {
            $success = $this->passwordRecoveryService->resetPassword(
                $data['token'],
                $data['newPassword']
            );

            if (!$success) {
                return $this->json([
                    'error' => 'Invalid or expired reset token'
                ], 400);
            }

            return $this->json([
                'message' => 'Password reset successfully'
            ], 200);

        } catch (\InvalidArgumentException $e) {
            return $this->json([
                'error' => $e->getMessage()
            ], 400);
        }
    }
}
