<?php

namespace App\Http\Controllers\Dashboard;

use App\DTOs\Dashboard\ProfileDTO;
use App\Services\Dashboard\ProfileService;
use Illuminate\Http\Request;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Profile\UpdateProfileRequest;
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

    public function update(UpdateProfileRequest $request)
    {
        $dto = ProfileDTO::fromRequest($request);
        $res = $this->service->update($dto);

        return ResponseHelper::success(
            new UserResource($res),
            ModuleLangHelper::get($this->moduleName, 'update')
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
