<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotUserPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisteredUserRequest;
use App\Http\Requests\Auth\ResetUserPasswordRequest;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Resources\Auth\RegisteredUserResource;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

// class AuthController extends Controller
// {
//     protected $service;

//     public function __construct(UserService $service)
//     {
//         $this->service = $service;
//     }

//     public function login(LoginRequest $request)
//     {
//         $res = $this->service->login($request->validated());

//         if (!$res) {
//             return ResponseHelper::error(
//                 null,
//                 __('auth.failed'),
//                 401
//             );
//         }

//         return ResponseHelper::success(
//             $res,
//             __('auth.success')
//         );
//     }

//     public function register(RegisteredUserRequest $request): JsonResponse
//     {
//         $res = $this->service->register($request->validated());

//         return ResponseHelper::success(
//             new RegisteredUserResource($res),
//             __('auth.success')
//         );
//     }

//     public function emailVerify(EmailVerificationRequest $request): JsonResponse
//     {
//         if ($request->user()->hasVerifiedEmail()) {
//             return ResponseHelper::error(
//                 null,
//                 __('auth.email_already_verified'),
//                 403
//             );
//         }

//         $this->service->emailVerify($request->user());

//         return ResponseHelper::success(
//             null,
//             __('auth.email_verified')
//         );
//     }

//     public function emailVerifyNotification(Request $request): JsonResponse
//     {
//         if ($request->user()->hasVerifiedEmail()) {
//             return ResponseHelper::error(
//                 null,
//                 __('auth.email_already_verified'),
//                 403
//             );
//         }

//         $this->service->sendVerificationEmail($request->user());

//         return ResponseHelper::success(
//             null,
//             __('auth.verification_link_sent')
//         );
//     }

//     public function forgotPassword(ForgotUserPasswordRequest $request): JsonResponse
//     {
//         $status = $this->service->forgotPassword($request->email);

//         if ($status !== Password::RESET_LINK_SENT) {
//             throw ValidationException::withMessages([
//                 'email' => [__($status)],
//             ]);
//         }

//         return ResponseHelper::success(
//             null,
//             __($status)
//         );
//     }

//     public function resetPassword(ResetUserPasswordRequest $request): JsonResponse
//     {
//         $status = $this->service->resetPassword($request->only(
//             'email',
//             'password',
//             'password_confirmation',
//             'token'
//         ));

//         if ($status !== Password::PASSWORD_RESET) {
//             throw ValidationException::withMessages([
//                 'email' => [__($status)],
//             ]);
//         }

//         return ResponseHelper::success(null, __($status));
//     }

//     public function logout(Request $request)
//     {
//         $this->service->logout($request->user());

//         return ResponseHelper::success([], __('auth.logout'), 200);
//     }
// }
