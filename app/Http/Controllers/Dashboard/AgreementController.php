<?php

namespace App\Http\Controllers\Dashboard;

use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Agreement\StoreAgreementRequest;
use App\Http\Resources\AgreementDetailResource;
use App\Http\Resources\AgreementResource;
use App\Models\Agreement;
use App\Services\Dashboard\AgreementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AgreementController extends Controller
{
    protected $service;
    protected string $moduleName = 'agreement';

    public function __construct(AgreementService $agreementService)
    {
        $this->service = $agreementService;
    }

    public function listAgreements(Request $request): JsonResponse
    {
        $res = $this->service->listAgreements($request);

        return ResponseHelper::success(
            paginate_with_resource(AgreementResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    public function storeAgreement(StoreAgreementRequest $request): JsonResponse
    {
        $res = $this->service->storeAgreement($request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store'));
    }

    public function showAgreement(Agreement $data): JsonResponse
    {
        $res = $this->service->showAgreement($data);
        return ResponseHelper::success(new AgreementDetailResource($res), ModuleLangHelper::get($this->moduleName, 'show'));
    }
}
