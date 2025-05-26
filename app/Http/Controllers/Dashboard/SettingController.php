<?php

namespace App\Http\Controllers\Dashboard;

use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Company\CompanyTeam\StoreCompanyTeamRequest;
use App\Http\Requests\Dashboard\Company\CompanyTeam\UpdateCompanyTeamRequest;
use App\Http\Requests\Dashboard\Company\StoreCompanyRequest;
use App\Http\Requests\Dashboard\Company\UpdateCompanyRequest;
use App\Http\Requests\Dashboard\Company\InviteEmployee;
use App\Http\Resources\Dashboard\CompanyResource;
use App\Http\Resources\Dashboard\CompanyTeamResource;
use App\Models\CompanyTeam;
use App\Services\Dashboard\SettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    protected $service;
    protected string $moduleName = 'profile';

    public function __construct(SettingService $service)
    {
        $this->service = $service;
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
    public function setupCompany(StoreCompanyRequest $request): JsonResponse
    {
        $res = $this->service->setupCompany($request->validated());
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'create_company'));
    }

    public function showCompany(): JsonResponse
    {
        $res = $this->service->showCompany();
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'show_company'));
    }

    public function updateCompany(UpdateCompanyRequest $request): JsonResponse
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
        return ResponseHelper::success(CompanyTeamResource::collection($res), ModuleLangHelper::get($this->moduleName, 'index_team'));
    }

    public function storeTeam(StoreCompanyTeamRequest $request): JsonResponse
    {
        $res = $this->service->storeTeam($request->validated());
        return ResponseHelper::success(new CompanyTeamResource($res), ModuleLangHelper::get($this->moduleName, 'create_team'));
    }

    public function showTeam(CompanyTeam $data): JsonResponse
    {
        $res = $this->service->showTeam($data);
        return ResponseHelper::success(new CompanyTeamResource($res), ModuleLangHelper::get($this->moduleName, 'show_team'));
    }

    public function updateTeam(UpdateCompanyTeamRequest $request, CompanyTeam $data): JsonResponse
    {
        $res = $this->service->updateTeam($data, $request->validated());
        return ResponseHelper::success(new CompanyTeamResource($res), ModuleLangHelper::get($this->moduleName, 'update_team'));
    }

    public function destroyTeam(Request $request): JsonResponse
    {
        $ids = $request->input('ids');
        $force = $request->input('force', false);
        $res = $this->service->destroyTeam($ids, $force);

        return ResponseHelper::success(new CompanyTeamResource($res), ModuleLangHelper::get($this->moduleName, 'destroy_team'));
    }


    // ----------------- Invite User ----------------- \\
    public function inviteEmployee(InviteEmployee $request): JsonResponse
    {
        $res = $this->service->inviteEmployee($request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'invite_employee'));
    }
}
