<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;

trait ValidationTrait
{
    /**
     * Validate email format
     */
    protected function validateEmail(string $email): ?JsonResponse
    {
        if (empty($email)) {
            return $this->json(['error' => 'Email is required'], 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->json(['error' => 'Invalid email format'], 400);
        }

        return null;
    }

    /**
     * Validate password strength
     */
    protected function validatePassword(string $password): ?JsonResponse
    {
        if (empty($password)) {
            return $this->json(['error' => 'Password is required'], 400);
        }

        $errors = [];
        if (strlen($password) < 12) $errors[] = 'At least 12 characters';
        if (!preg_match('/[A-Z]/', $password)) $errors[] = 'One uppercase letter';
        if (!preg_match('/[0-9]/', $password)) $errors[] = 'One number';
        if (!preg_match('/[^A-Za-z0-9]/', $password)) $errors[] = 'One special character';

        if (!empty($errors)) {
            return $this->json([
                'error' => 'Password requirements not met',
                'details' => $errors
            ], 400);
        }

        return null;
    }

    /**
     * Validate required fields
     */
    protected function validateRequiredFields(array $data, array $requiredFields): ?JsonResponse
    {
        $missing = [];
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                $missing[] = $field;
            }
        }

        if (!empty($missing)) {
            return $this->json([
                'error' => 'Missing required fields',
                'fields' => $missing
            ], 400);
        }

        return null;
    }

    /**
     * Validate integer ID
     */
    protected function validateId(?int $id, string $entityName = 'Entity'): ?JsonResponse
    {
        if ($id === null || $id <= 0) {
            return $this->json([
                'error' => "$entityName ID is invalid"
            ], 400);
        }

        return null;
    }

    /**
     * Return not found response
     */
    protected function notFoundResponse(string $entityName = 'Resource'): JsonResponse
    {
        return $this->json([
            'error' => "$entityName not found"
        ], 404);
    }

    /**
     * Return unauthorized response
     */
    protected function unauthorizedResponse(string $message = 'Unauthorized'): JsonResponse
    {
        return $this->json([
            'error' => $message
        ], 403);
    }

    /**
     * Return server error response
     */
    protected function serverErrorResponse(string $message = 'Internal server error'): JsonResponse
    {
        return $this->json([
            'error' => $message
        ], 500);
    }

    protected function badRequestResponse(string $message): JsonResponse
    {
        return $this->json(['error' => $message], 400);
    }

    protected function createdResponse(array $data, string $message = 'Created successfully'): JsonResponse
    {
        return $this->json(array_merge(['message' => $message], $data), 201);
    }

    protected function successResponse(array $data = [], string $message = 'Success'): JsonResponse
    {
        return $this->json(array_merge(['message' => $message], $data), 200);
    }

    protected function conflictResponse(string $message): JsonResponse
    {
        return $this->json(['error' => $message], 409);
    }
}
