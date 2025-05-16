<?php

namespace App\Http\Controllers\Dashboard;

use App\Services\Dashboard\ProfileService;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Profile\StoreProfileCompanyRequest;
use App\Http\Requests\Dashboard\Profile\StoreProfileRequest;
use App\Http\Requests\Dashboard\Profile\UpdateProfileCompanyRequest;
use App\Http\Requests\Dashboard\Profile\UpdateProfileRequest;
use App\Http\Requests\Dashboard\Profile\VerifyEmailProfileRequest;
use App\Http\Resources\Auth\UserResource;
use App\Http\Resources\Dashboard\CompanyResource;
use App\Http\Resources\Dashboard\PackageResource;
use App\Http\Resources\Dashboard\SubscriptionResource;
use App\Models\CompanyTeam;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    protected $service;
    protected string $moduleName = 'profile';

    public function __construct(ProfileService $service)
    {
        $this->service = $service;
    }

    // ----------------- User ----------------- \\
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
            new UserResource($res),
            ModuleLangHelper::get($this->moduleName, 'request_email_verification')
        );
    }

    public function verifyEmail(VerifyEmailProfileRequest $request): JsonResponse
    {
        $res = $this->service->verifyEmail($request->validated());

        return ResponseHelper::success(
            new UserResource($res),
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

    // ----------------- Subscription ----------------- \\
    public function updatePackage(Request $request): JsonResponse
    {
        $res = $this->service->updatePackage($request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'update_package'));
    }

    public function updatePayment(Request $request): JsonResponse
    {
        $res = $this->service->updatePayment($request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'update_payment'));
    }

    public function createIntent(Request $request): JsonResponse
    {
        $res = $this->service->createIntent($request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'create_intent'));
    }

    public function createTrial(): JsonResponse
    {
        $res = $this->service->createTrial();
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'create_trial'));
    }

    // ----------------- Company ----------------- \\
    public function storeCompany(StoreProfileCompanyRequest $request): JsonResponse
    {
        $res = $this->service->storeCompany($request->validated());
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'create_company'));
    }

    public function showCompany(): JsonResponse
    {
        $res = $this->service->showCompany();
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'show_company'));
    }

    public function updateCompany(UpdateProfileCompanyRequest $request): JsonResponse
    {
        $res = $this->service->updateCompany($request->validated());
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'update_company'));
    }

    public function destroyCompany(): JsonResponse
    {
        $res = $this->service->destroyCompany();
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'destroy_company'));
    }


    // ----------------- Team ----------------- \\
    public function indexTeam(Request $request): JsonResponse
    {
        $res = $this->service->indexTeam($request);
        return ResponseHelper::success(CompanyResource::collection($res), ModuleLangHelper::get($this->moduleName, 'index_team'));
    }

    public function storeTeam(StoreProfileCompanyRequest $request): JsonResponse
    {
        $res = $this->service->storeTeam($request->validated());
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'create_team'));
    }

    public function showTeam(CompanyTeam $data): JsonResponse
    {
        $res = $this->service->showTeam($data);
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'show_team'));
    }

    public function updateTeam(UpdateProfileCompanyRequest $request, CompanyTeam $data): JsonResponse
    {
        $res = $this->service->updateTeam($data, $request->validated());
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'update_team'));
    }

    public function destroyTeam(Request $request): JsonResponse
    {
        $ids = $request->input('ids');
        $force = $request->input('force', false);
        $res = $this->service->destroyTeam($ids, $force);

        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'destroy_team'));
    }
}
