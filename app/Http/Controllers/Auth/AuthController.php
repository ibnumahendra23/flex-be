<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\UnauthenticatedController;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\PostLoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\Auth\NewAccessTokenResource;
use App\Http\Resources\Auth\UserResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends UnauthenticatedController
{
    protected AuthService $service;

    public function __construct(AuthService $service)
    {
        $this->service = $service;
    }

    /**
     * Authenticate a user.
     *
     * @param PostLoginRequest $request
     *
     * @return NewAccessTokenResource
     *
     * @throws AuthenticationException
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
     * Create a new user.
     *
     * @param Request     $request
     * @param UserService $userService
     *
     * @return UserResource
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $res = $this->service->register($request);
        return ResponseHelper::success(
            new UserResource($res),
            __('auth.register_success')
        );
    }


    /**
     * Logout the user.
     *
     * @return JsonResponse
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
