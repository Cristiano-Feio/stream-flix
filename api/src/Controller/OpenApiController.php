<?php

namespace App\Controller;

use OpenApi\Generator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class OpenApiController extends AbstractController
{
    #[Route('/api/openapi.json', name: 'api_openapi_json', methods: ['GET'])]
    public function openApiJson(): JsonResponse
    {
        // Scan controllers and Kernel for OpenAPI annotations
        $openapi = Generator::scan([
            __DIR__ . '/../Controller',
            __DIR__ . '/../Kernel.php',
        ], [
            'version' => '3.1.0',
        ]);

        // Get the JSON representation
        $json = $openapi->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        // Decode and re-encode to ensure proper JSON format
        $data = json_decode($json, true);

        // Ensure version is 3.1.0
        if (isset($data['openapi'])) {
            $data['openapi'] = '3.1.0';
        }

        return new JsonResponse($data, 200, [
            'Content-Type' => 'application/json',
        ]);
    }
}
