<?php

namespace App\Http\Controllers\Dashboard;

use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Agreement\StoreAgreementRequest;
use App\Http\Requests\Dashboard\Agreement\UpdateAgreementRequest;
use App\Http\Requests\DeleteMultipleRequest;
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
        return ResponseHelper::success(new AgreementDetailResource($res), ModuleLangHelper::get($this->moduleName, 'store'));
    }

    public function showAgreement(Agreement $data): JsonResponse
    {
        $res = $this->service->showAgreement($data);
        return ResponseHelper::success(new AgreementDetailResource($res), ModuleLangHelper::get($this->moduleName, 'show'));
    }

    public function destroyAgreement(DeleteMultipleRequest $request): JsonResponse
    {
        // $this->authorize('destroy', Agreement::class);

        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyAgreement($ids, $force);

        return ResponseHelper::success(
            AgreementResource::collection($res),
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    public function updateAgreement(UpdateAgreementRequest $request, Agreement $data): JsonResponse
    {
        // $this->authorize('update', $data);
        $res = $this->service->updateAgreement($data, $request->validated());
        return ResponseHelper::success(new AgreementDetailResource($res), ModuleLangHelper::get($this->moduleName, 'update'));
    }

    public function send(Agreement $data, Request $request): JsonResponse
    {
        // $this->authorize('update', $data);
        $res = $this->service->send($data, $request->all());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'send'));
    }

    public function portalAgreement($lead_id, $agreement_id): JsonResponse
    {
        $res = $this->service->portalAgreement($lead_id, $agreement_id);
        return ResponseHelper::success(new AgreementDetailResource($res), ModuleLangHelper::get($this->moduleName, 'portal_agreement'));
    }
    
}
