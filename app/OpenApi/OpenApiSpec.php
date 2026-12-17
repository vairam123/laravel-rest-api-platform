<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Laravel REST API Platform',
    description: 'REST API documentation for authentication, profile management and password management.'
)]
#[OA\Server(
    url: 'http://127.0.0.1:8000',
    description: 'Local development server'
)]
#[OA\Tag(
    name: 'Authentication',
    description: 'User registration, login and logout endpoints'
)]
#[OA\Tag(
    name: 'Profile',
    description: 'User profile management endpoints'
)]
#[OA\Tag(
    name: 'Password Management',
    description: 'Password change and reset endpoints'
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    description: 'Enter your Laravel Sanctum API token'
)]
class OpenApiSpec
{
}
