<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\TranslatableException;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\UnauthenticatedController;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\PostLoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\Auth\NewAccessTokenResource;
use App\Http\Resources\Auth\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicController extends UnauthenticatedController
{
    protected UserService $service;

    public function __construct(UserService $service)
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
    public function register(RegisterRequest $request, UserService $userService): JsonResponse
    {
        $res = $userService->createUser($request);

        // return new UserResource($user);
        return ResponseHelper::success(
            new UserResource($res),
            __('auth.register_success')
        );
    }

    /**
     * Send a password reset token by email to the user.
     *
     * @param Request     $request
     * @param UserService $userService
     *
     * @return array<void>
     */
    public function postPasswordResetRequest(Request $request, UserService $userService): array
    {
        $userService->requestPasswordResetToken($request->all());

        return [];
    }

    /**
     * Reset the user password if token is valid.
     *
     * @param Request     $request
     * @param UserService $userService
     *
     * @return array<void>
     */
    public function postPasswordResetSubmit(Request $request, UserService $userService): array
    {
        $userService->resetPassword($request->all());

        return [];
    }
}
