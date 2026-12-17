<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Password as PasswordFacade;
use App\Traits\ApiResponse;
use OpenApi\Attributes as OA;

class PasswordController extends Controller
{
    use ApiResponse;

    /**
     * Change the authenticated user's password.
     */
    #[OA\Post(
        path: '/api/change-password',
        operationId: 'changePassword',
        tags: ['Password Management'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['current_password', 'password', 'password_confirmation'],
                properties: [
                    new OA\Property(
                        property: 'current_password',
                        type: 'string',
                        example: 'OldPassword@123'
                    ),
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        minLength: 8,
                        example: 'NewPassword@123'
                    ),
                    new OA\Property(
                        property: 'password_confirmation',
                        type: 'string',
                        example: 'NewPassword@123'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Password changed successfully'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated'
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error or incorrect current password'
            )
        ]
    )]
    public function change(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8),
            ],
        ]);

        $user = $request->user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['The current password is incorrect.'],
            ]);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        $user->tokens()->delete();

        return $this->successResponse(
            'Password changed successfully. Please log in again.'
        );
    }

    /**
     * Send a password reset link to the user's email.
     */
    #[OA\Post(
        path: '/api/forgot-password',
        operationId: 'forgotPassword',
        tags: ['Password Management'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email'],
                properties: [
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        format: 'email',
                        example: 'user@example.com'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Password reset link sent successfully'
            ),
            new OA\Response(
                response: 422,
                description: 'Unable to send password reset link or validation error'
            )
        ]
    )]
    public function forgot(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = PasswordFacade::sendResetLink(
            $request->only('email')
        );

        if ($status === PasswordFacade::RESET_LINK_SENT) {
            return $this->successResponse(
                'Password reset link sent successfully.'
            );
        }

        return $this->errorResponse(
            'Unable to send password reset link.',
            422
        );
    }

    /**
     * Reset the user's password using the reset token.
     */
    #[OA\Post(
        path: '/api/reset-password',
        operationId: 'resetPassword',
        tags: ['Password Management'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'token', 'password', 'password_confirmation'],
                properties: [
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        format: 'email',
                        example: 'user@example.com'
                    ),
                    new OA\Property(
                        property: 'token',
                        type: 'string',
                        example: 'reset-token-from-email'
                    ),
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        minLength: 8,
                        example: 'NewPassword@123'
                    ),
                    new OA\Property(
                        property: 'password_confirmation',
                        type: 'string',
                        example: 'NewPassword@123'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Password reset successfully'
            ),
            new OA\Response(
                response: 422,
                description: 'Unable to reset password or validation error'
            )
        ]
    )]
    public function reset(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'token' => ['required', 'string'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8),
            ],
        ]);

        $status = PasswordFacade::reset(
            $validated,
            function ($user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();

                $user->tokens()->delete();
            }
        );

        if ($status === PasswordFacade::PASSWORD_RESET) {
            return $this->successResponse(
                'Password reset successfully. Please log in again.'
            );
        }

        return $this->errorResponse(
            'Unable to reset password.',
            422
        );
    }
}
