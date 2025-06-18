<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\UnauthenticatedController;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\PostLoginRequest;
use App\Http\Requests\Auth\RegisterEmployeeRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\Auth\NewAccessTokenResource;
use App\Http\Resources\Auth\UserResource;
use App\Http\Resources\Auth\InvitationTokenResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Auth",
 *     description="Authentication endpoints"
 * )
 */
class AuthController extends UnauthenticatedController
{
    protected AuthService $service;

    public function __construct(AuthService $service)
    {
        $this->service = $service;
    }

    /**
     * @OA\Post(
     *     path="/api/login",
     *     tags={"Auth"},
     *     summary="Login a user",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","password"},
     *             @OA\Property(property="email", type="string", format="email"),
     *             @OA\Property(property="password", type="string", format="password")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Logged in",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean"),
     *             @OA\Property(property="code", type="integer"),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="result", type="object", ref="#/components/schemas/NewAccessTokenResource"),
     *             @OA\Property(
     *                 property="errors",
     *                 oneOf={
     *                     @OA\Schema(type="array", @OA\Items(type="string")),
     *                     @OA\Schema(type="object"),
     *                     @OA\Schema(type="null")
     *                 },
     *                 nullable=true
     *             )
     *         )
     *     )
     * )
     *
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $res = $this->service->login($request);
        return ResponseHelper::success(
            new NewAccessTokenResource($res),
            __('auth.success')
        );
    }

    /**
     * @OA\Post(
     *     path="/api/register",
     *     tags={"Auth"},
     *     summary="Register a new user",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","password","name"},
     *             @OA\Property(property="email", type="string", format="email"),
     *             @OA\Property(property="password", type="string", format="password"),
     *             @OA\Property(property="name", type="string")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Registered",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean"),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="result", type="object")
     *         )
     *     )
     * )
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $res = $this->service->register($request);
        return ResponseHelper::success(
            new UserResource($res),
            __('auth.register_success')
        );
    }

    public function checkInvitationToken(Request $request): JsonResponse
    {
        $res = $this->service->checkInvitationToken($request);
        return ResponseHelper::success(
            new InvitationTokenResource($res),
            __('auth.invitation_token_validated')
        );
    }

    public function registerEmployee(RegisterEmployeeRequest $request): JsonResponse
    {
        $res = $this->service->registerEmployee($request);
        return ResponseHelper::success(
            new UserResource($res),
            __('auth.register_employee_success')
        );
    }
    
    /**
     * @OA\Delete(
     *     path="/api/logout",
     *     tags={"Auth"},
     *     summary="Logout the authenticated user",
     *     @OA\Response(
     *         response=200,
     *         description="Logged out",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean"),
     *             @OA\Property(property="message", type="string")
     *         )
     *     )
     * )
     */
    public function logout(): JsonResponse
    {
        $this->service->logout();
        return ResponseHelper::success(
            null,
            __('auth.logout')
        );
    }
}
