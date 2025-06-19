<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\UnauthenticatedController;
use App\Http\Requests\Auth\ForgotUserPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\PostLoginRequest;
use App\Http\Requests\Auth\RegisterEmployeeRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResetUserPasswordRequest;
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

    public function login(LoginRequest $request): JsonResponse
    {
        $res = $this->service->login($request->validated());
        return ResponseHelper::success(
            new NewAccessTokenResource($res),
            __('auth.success')
        );
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $res = $this->service->register($request->validated());
        return ResponseHelper::success(
            new UserResource($res),
            __('auth.register_success')
        );
    }

    public function registerEmployee(RegisterEmployeeRequest $request): JsonResponse
    {
        $res = $this->service->registerEmployee($request->validated());
        return ResponseHelper::success(
            new UserResource($res),
            __('auth.register_employee_success')
        );
    }

    public function registerEmployeeVerify(Request $request): JsonResponse
    {
        $res = $this->service->registerEmployeeVerify($request->query('token'));
        return ResponseHelper::success(
            new InvitationTokenResource($res),
            __('auth.invitation_token_valid')
        );
    }

    public function forgotPassword(ForgotUserPasswordRequest $request): JsonResponse
    {
        $res = $this->service->forgotPassword($request->validated());
        return ResponseHelper::success(
            $res,
            __('auth.forgot_password_success')
        );
    }

    public function resetPassword(ResetUserPasswordRequest $request): JsonResponse
    {
        $res = $this->service->resetPassword($request->validated());
        return ResponseHelper::success(
            $res,
            __('auth.reset_password_success')
        );
    }

    public function resetPasswordVerify(Request $request): JsonResponse
    {
        $res = $this->service->resetPasswordVerify($request->query('token'), $request->query('email'));
        return ResponseHelper::success(
            new UserResource($res),
            __('auth.reset_password_token_valid')
        );
    }

    public function logout(): JsonResponse
    {
        $this->service->logout();
        return ResponseHelper::success(
            null,
            __('auth.logout')
        );
    }
}
