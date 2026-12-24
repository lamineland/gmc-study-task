<?php

namespace App\OpenApi;

use OpenApi\Spec as OA;

#[OA\OpenApi]
#[OA\Info(
    title: 'Study Task API',
    description: 'JSON API for managing study tasks.',
    version: '1.0.0',
)]
#[OA\Server(url: '/', description: 'Application server')]
class OpenApiSpec {}
