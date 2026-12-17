<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Traits\ApiResponse;
use OpenApi\Attributes as OA;

class ProfileController extends Controller
{
    use ApiResponse;

    /**
     * Display the authenticated user's profile.
     */
    #[OA\Get(
        path: '/api/profile',
        operationId: 'getProfile',
        summary: 'Retrieve authenticated user profile',
        tags: ['Profile'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Profile retrieved successfully.'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated.'
            )
        ]
    )]
    public function show(Request $request): JsonResponse
    {
        return $this->successResponse(
            'Profile retrieved successfully.',
            $request->user()
        );
    }

    /**
     * Update the authenticated user's profile.
     */
    #[OA\Put(
        path: '/api/profile',
        operationId: 'updateProfile',
        summary: 'Update authenticated user profile',
        tags: ['Profile'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email'],
                properties: [
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        maxLength: 255,
                        example: 'John Doe'
                    ),
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        format: 'email',
                        maxLength: 255,
                        example: 'john@example.com'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Profile updated successfully.'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated.'
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error.'
            )
        ]
    )]
    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        // Check whether the email address has changed.
        if ($user->email !== $validated['email']) {
            $validated['email_verified_at'] = null;
        }

        $user->update($validated);

        return $this->successResponse(
            'Profile updated successfully.',
            $user->fresh()
        );
    }
}
