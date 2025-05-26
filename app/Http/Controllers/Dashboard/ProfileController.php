<?php

namespace App\Http\Controllers\Dashboard;

use App\Services\Dashboard\ProfileService;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Profile\UpdateProfileRequest;
use App\Http\Requests\Dashboard\Profile\VerifyEmailProfileRequest;
use App\Http\Resources\Auth\UserResource;
use Illuminate\Http\JsonResponse;

class ProfileController extends Controller
{
    protected $service;
    protected string $moduleName = 'profile';

    public function __construct(ProfileService $service)
    {
        $this->service = $service;
    }

    public function show(): JsonResponse
    {
        $res = $this->service->show();

        return ResponseHelper::success(
            new UserResource($res),
            ModuleLangHelper::get($this->moduleName, 'show')
        );
    }

    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $res = $this->service->update($request->validated());

        return ResponseHelper::success(
            new UserResource($res),
            ModuleLangHelper::get($this->moduleName, 'update')
        );
    }

    public function requestEmail(): JsonResponse
    {
        $res = $this->service->requestEmail();

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'request_email_verification')
        );
    }

    public function verifyEmail(VerifyEmailProfileRequest $request): JsonResponse
    {
        $res = $this->service->verifyEmail($request->validated());

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'verify_email_verification')
        );
    }

    public function destroy(): JsonResponse
    {
        $res = $this->service->destroy();

        return ResponseHelper::success(
            new UserResource($res),
            ModuleLangHelper::get($this->moduleName, 'destroy')
        );
    }
}
