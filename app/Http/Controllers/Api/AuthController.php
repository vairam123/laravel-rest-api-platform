<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Traits\ApiResponse;
use OpenApi\Attributes as OA;

class AuthController extends Controller
{
    use ApiResponse;

    /**
     * Register a new user and generate an API token.
     */
    #[OA\Post(
        path: '/api/register',
        operationId: 'registerUser',
        summary: 'Register a new user',
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email', 'password', 'password_confirmation'],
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
                        example: 'john@example.com'
                    ),
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        format: 'password',
                        minLength: 8,
                        example: 'Password@123'
                    ),
                    new OA\Property(
                        property: 'password_confirmation',
                        type: 'string',
                        format: 'password',
                        example: 'Password@123'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'User registered successfully.'
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error.'
            )
        ]
    )]
    public function register(RegisterRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return $this->successResponse(
            'User registered successfully.',
            [
                'user' => $user,
                'token' => $token,
                'token_type' => 'Bearer',
            ],
            201
        );
    }

    /**
     * Authenticate a user and generate an API token.
     */
    #[OA\Post(
        path: '/api/login',
        operationId: 'loginUser',
        summary: 'Authenticate user and generate API token',
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        format: 'email',
                        example: 'john@example.com'
                    ),
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        format: 'password',
                        example: 'Password@123'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Login successful.'
            ),
            new OA\Response(
                response: 401,
                description: 'Invalid email or password.'
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error.'
            )
        ]
    )]
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        if (! Auth::attempt($credentials)) {
            return $this->errorResponse(
                'Invalid email or password.',
                401
            );
        }

        $user = Auth::user();

        $token = $user->createToken('api-token')->plainTextToken;

        return $this->successResponse(
            'Login successful.',
            [
                'user' => $user,
                'token' => $token,
                'token_type' => 'Bearer',
            ]
        );
    }

    /**
     * Revoke the current API token.
     */
    #[OA\Post(
        path: '/api/logout',
        operationId: 'logoutUser',
        summary: 'Logout current user',
        tags: ['Authentication'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Logged out successfully.'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated.'
            )
        ]
    )]
    public function logout(): JsonResponse
    {
        request()->user()->currentAccessToken()->delete();

        return $this->successResponse(
            'Logged out successfully.'
        );
    }

    /**
     * Revoke all API tokens belonging to the authenticated user.
     */
    #[OA\Post(
        path: '/api/logout-all',
        operationId: 'logoutAllTokens',
        summary: 'Logout from all sessions',
        tags: ['Authentication'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'All sessions have been logged out.'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated.'
            )
        ]
    )]
    public function logoutAll(): JsonResponse
    {
        request()->user()->tokens()->delete();

        return $this->successResponse(
            'All sessions have been logged out.'
        );
    }

    /**
     * Retrieve the authenticated user.
     */
    #[OA\Get(
        path: '/api/user',
        operationId: 'getAuthenticatedUser',
        summary: 'Retrieve authenticated user',
        tags: ['Authentication'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Authenticated user retrieved successfully.'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated.'
            )
        ]
    )]
    public function user(Request $request): JsonResponse
    {
        return response()->json($request->user());
    }
}
