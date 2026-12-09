<?php

namespace App;

use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

#[OA\OpenApi(
    openapi: '3.1.0',
    info: new OA\Info(
        title: 'StreamFlix API',
        version: '1.0.0',
        description: 'API documentation for StreamFlix - A streaming platform'
    ),
    servers: [
        new OA\Server(url: 'http://localhost:8000', description: 'Local server')
    ],
    components: new OA\Components(
        securitySchemes: [
            'Bearer' => new OA\SecurityScheme(
                securityScheme: 'Bearer',
                type: 'http',
                scheme: 'bearer',
                bearerFormat: 'JWT'
            )
        ]
    )
)]
class Kernel extends BaseKernel
{
    use MicroKernelTrait;
}
