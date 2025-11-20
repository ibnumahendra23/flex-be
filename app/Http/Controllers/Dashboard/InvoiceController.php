<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\InvoiceStatusEnum;
use App\Exceptions\TranslatableException;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Invoice\StoreInvoiceRequest;
use App\Http\Requests\Dashboard\Invoice\UpdateInvoiceRequest;
use App\Http\Requests\DeleteMultipleRequest;
use App\Http\Resources\Dashboard\InvoiceResource;
use App\Http\Resources\Dashboard\PortalInvoiceResource;
use App\Helpers\FileHelper;
use App\Models\Invoice;
use App\Models\Lead;
use App\Services\Dashboard\InvoiceService;
use App\Services\OpenAiInvoiceService;
use App\Services\PdfStorageService;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InvoiceController extends Controller
{
    protected $service;
    protected $openAiService;
    protected string $moduleName = 'invoice';

    public function __construct(InvoiceService $service, OpenAiInvoiceService $openAiService)
    {
        $this->service = $service;
        $this->openAiService = $openAiService;
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('view', Invoice::class);
        $res = $this->service->index($request);
        return ResponseHelper::success(
            paginate_with_resource(InvoiceResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    public function store(StoreInvoiceRequest $request): JsonResponse
    {
        $this->authorize('create', Invoice::class);
        $res = $this->service->store($request->validated());
        return ResponseHelper::success(
            new InvoiceResource($res),
            ModuleLangHelper::get($this->moduleName, 'store')
        );
    }
    public function createInvoiceFromAi(Request $request): JsonResponse
    {
        // 1. Validasi request
        $request->validate([
            'attachments' => 'required|file|mimes:pdf,jpg,jpeg,png,webp|max:5120', // Max 5MB
            'leads' => ['required', 'uuid', 'exists:leads,id'],
        ]);
        $file = $request->file('attachments');

        // 2. Encode file menjadi base64 untuk dikirim ke OpenAI
        $base64Image = base64_encode($file->get());
        $mimeType = $file->getMimeType();

        $response = $this->openAiService->createInvoiceFromAi($base64Image, $mimeType);

        $res = $this->service->createInvoiceFromAi($response, $request->all());
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'store')
        );
    }

    public function show(string $id): JsonResponse
    {
        $this->authorize('view', Invoice::class);
        $res = $this->service->show($id);
        return ResponseHelper::success(
            new InvoiceResource($res),
            ModuleLangHelper::get($this->moduleName, 'show')
        );
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice): JsonResponse
    {
        $this->authorize('update', Invoice::class);
        $res = $this->service->update($invoice, $request->validated());
        return ResponseHelper::success(
            new InvoiceResource($res),
            ModuleLangHelper::get($this->moduleName, 'update')
        );
    }
    public function createStripeInvoice(Invoice $id): JsonResponse
    {
        $res = $this->service->createStripeInvoice($id);
        return ResponseHelper::success(
            new InvoiceResource($res),
            ModuleLangHelper::get($this->moduleName, 'create_stripe_invoice')
        );
    }


    public function destroy(DeleteMultipleRequest $request): JsonResponse
    {
        $this->authorize('delete', Invoice::class);

        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroy($ids, $force);

        return ResponseHelper::success(
            InvoiceResource::collection($res),
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    public function sendInvoice(Invoice $id, Request $request): JsonResponse
    {
        $res = $this->service->sendInvoice($id, $request->all());
        return ResponseHelper::success(
            new InvoiceResource($res),
            ModuleLangHelper::get($this->moduleName, 'send')
        );
    }

    public function updateStatus(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:draft,sent,viewed,paid,overdue,cancelled'
        ]);

        $res = $this->service->updateStatus($id, $request->status);
        return ResponseHelper::success(
            new InvoiceResource($res),
            ModuleLangHelper::get($this->moduleName, 'status_update')
        );
    }

    public function summary(): JsonResponse
    {
        $res = $this->service->summary();
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'summary')
        );
    }

    public function portalInvoice($lead_id, $invoice_id): JsonResponse
    {
        $res = $this->service->portalInvoice($lead_id, $invoice_id);
        return ResponseHelper::success(new PortalInvoiceResource($res), ModuleLangHelper::get($this->moduleName, 'portal_invoice'));
    }

    public function portalInvoiceDownload($lead_id, $invoice_id): StreamedResponse
    {
        $query = Invoice::where('id', $invoice_id)
            ->with('company.latest_address', 'project', 'items.product', 'lead.address')
            ->whereHas('leads', function ($q) use ($lead_id) {
                $q->where('lead_id', $lead_id);
            })->first();

        if (!$query) {
            throw new TranslatableException(
                404,
                'api.ERROR.INVOICE.NOT_FOUND',
                'api.ERROR.INVOICE.NOT_FOUND'
            );
        }

        $invoice = PdfStorageService::generateInvoicePdf($query, false);
        $storage = Storage::disk('s3');
        $path = $invoice->pdf_path ?: FileHelper::pathFromUrl($invoice->pdf_url);

        if (!$path || !$storage->exists($path)) {
            $invoice = PdfStorageService::generateInvoicePdf($invoice->fresh(), true);
            $path = $invoice->pdf_path ?: FileHelper::pathFromUrl($invoice->pdf_url);
        }

        if (!$path || !$storage->exists($path)) {
            throw new TranslatableException(
                404,
                'api.ERROR.INVOICE.NOT_FOUND',
                'api.ERROR.INVOICE.NOT_FOUND'
            );
        }

        $fileName = PdfStorageService::buildFileName('Invoice', $invoice->invoice_number, (string) $invoice->id);

        return $storage->download($path, $fileName, ['Content-Type' => 'application/pdf']);
    }

    public function portalInvoiceStatus($lead_id, $invoice_id, Request $request): JsonResponse
    {
        $request = $request->validate([
            'status' => ['required', 'string', Rule::in([InvoiceStatusEnum::ACCEPTED->value, InvoiceStatusEnum::REJECTED->value])],
        ]);
        $res = $this->service->portalInvoiceStatus($lead_id, $invoice_id, $request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'status_invoice'));
    }

    public function listPortalInvoice(Lead $lead_id, Request $request): JsonResponse
    {
        $res = $this->service->listPortalInvoice($lead_id, $request);

        return ResponseHelper::success(
            paginate_with_resource(InvoiceResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }
    public function portalReview($lead_id, $review_id, Request $request): JsonResponse
    {
        $request = $request->validate([
            'stars' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['required', 'string'],
        ]);
        $res = $this->service->portalReview($lead_id, $review_id, $request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'status_invoice'));
    }
}
