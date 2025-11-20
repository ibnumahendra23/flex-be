<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\AgreementStatusEnum;
use App\Exceptions\TranslatableException;
use App\Helpers\FileHelper;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Agreement\StoreAgreementRequest;
use App\Http\Requests\Dashboard\Agreement\UpdateAgreementRequest;
use App\Http\Requests\DeleteMultipleRequest;
use App\Http\Resources\AgreementDetailResource;
use App\Http\Resources\AgreementResource;
use App\Models\Agreement;
use App\Models\Lead;
use App\Services\Dashboard\AgreementService;
use App\Services\PdfStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
        $this->authorize('view', Agreement::class);
        $res = $this->service->listAgreements($request);

        return ResponseHelper::success(
            paginate_with_resource(AgreementResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    public function storeAgreement(StoreAgreementRequest $request): JsonResponse
    {
        $this->authorize('create', Agreement::class);
        $res = $this->service->storeAgreement($request->validated());
        return ResponseHelper::success(new AgreementDetailResource($res), ModuleLangHelper::get($this->moduleName, 'store'));
    }

    public function showAgreement(Agreement $data): JsonResponse
    {
        $this->authorize('view', Agreement::class);
        $res = $this->service->showAgreement($data);
        return ResponseHelper::success(new AgreementDetailResource($res), ModuleLangHelper::get($this->moduleName, 'show'));
    }

    public function destroyAgreement(DeleteMultipleRequest $request): JsonResponse
    {
        $this->authorize('delete', Agreement::class);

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
        $this->authorize('update', Agreement::class);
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

    public function portalAgreementDownload($lead_id, $agreement_id): StreamedResponse
    {
        $query = Agreement::where('id', $agreement_id)
            ->with([
                'lead.address',
                'quote',
                'agreementItems.product',
                'agremeentExclusions',
                'agremeentPayment.terms',
                'agreementAddress',
                'company.latest_address'
            ])
            ->whereHas('agreementLeads', function ($q) use ($lead_id) {
                $q->where('lead_id', $lead_id);
            })->first();

        if (!$query) {
            throw new TranslatableException(
                404,
                'api.ERROR.AGREEMENT.NOT_FOUND',
                'api.ERROR.AGREEMENT.NOT_FOUND'
            );
        }

        $agreement = PdfStorageService::generateAgreementPdf($query, false);
        $storage = Storage::disk('s3');
        $path = $agreement->pdf_path ?: FileHelper::pathFromUrl($agreement->pdf_url);

        if (!$path || !$storage->exists($path)) {
            $agreement = PdfStorageService::generateAgreementPdf($agreement->fresh(), true);
            $path = $agreement->pdf_path ?: FileHelper::pathFromUrl($agreement->pdf_url);
        }

        if (!$path || !$storage->exists($path)) {
            throw new TranslatableException(
                404,
                'api.ERROR.AGREEMENT.NOT_FOUND',
                'api.ERROR.AGREEMENT.NOT_FOUND'
            );
        }

        $fileName = PdfStorageService::buildFileName('Agreement', $agreement->agreement_number, (string) $agreement->id);

        return $storage->download($path, $fileName, ['Content-Type' => 'application/pdf']);
    }

    public function portalAgreementStatus($lead_id, $agreement_id, Request $request): JsonResponse
    {
        $request = $request->validate([
            'status' => ['required', 'string', Rule::in([AgreementStatusEnum::ACCEPTED->value, AgreementStatusEnum::REJECTED->value])],
            'reject_reason' => ['nullable', 'string', 'max:65535'],
            'customer_signature' => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png,webp'],
        ]);
        $res = $this->service->portalAgreementStatus($lead_id, $agreement_id, $request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'status_agreement'));
    }

    public function portalAgreementRevision($lead_id, $agreement_id, Request $request): JsonResponse
    {
        $request = $request->validate([
            'revision_note' => ['required', 'string', 'max:65535'],
        ]);
        $res = $this->service->portalAgreementRevision($lead_id, $agreement_id, $request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'reject_agreement'));
    }

    public function listPortalAgreement(Lead $lead_id, Request $request): JsonResponse
    {
        $res = $this->service->listPortalAgreement($lead_id, $request);

        return ResponseHelper::success(
            paginate_with_resource(AgreementResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }
}
