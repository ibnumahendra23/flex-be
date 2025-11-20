<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Quote\StoreQuoteRequest;
use App\Http\Requests\Dashboard\Quote\UpdateQuoteRequest;
use App\Http\Resources\Dashboard\QuoteResource;
use App\Http\Resources\Dashboard\InvoiceResource;
use App\Services\Dashboard\QuoteService;
use App\Services\PdfStorageService;
use App\Models\Quote;
use App\Enums\QuoteStatusEnum;
use App\Exceptions\TranslatableException;
use App\Helpers\FileHelper;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Requests\DeleteMultipleRequest;
use App\Http\Resources\Dashboard\PortalQuoteResource;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Validation\Rule;

/**
 * @OA\Tag(
 *     name="Quote",
 *     description="Quote management endpoints"
 * )
 */
class QuoteController extends Controller
{
    protected $service;
    protected string $moduleName = 'quote';

    public function __construct(QuoteService $quoteService)
    {
        $this->service = $quoteService;
    }

    /**
     * @OA\Get(
     *     path="/api/quotes",
     *     tags={"Quote"},
     *     summary="List all quotes",
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Quotes fetched successfully."),
     *             @OA\Property(property="result", type="object",
     *                 @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/QuoteResource")),
     *                 @OA\Property(property="links", type="object"),
     *                 @OA\Property(property="meta", type="object")
     *             ),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('view', Quote::class);

        $res = $this->service->index($request);

        return ResponseHelper::success(
            paginate_with_resource(QuoteResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    /**
     * @OA\Post(
     *     path="/api/quotes",
     *     tags={"Quote"},
     *     summary="Create a new quote",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/StoreQuoteRequest")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Created",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=201),
     *             @OA\Property(property="message", type="string", example="Quote created."),
     *             @OA\Property(property="result", ref="#/components/schemas/QuoteResource"),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     )
     * )
     */
    public function store(StoreQuoteRequest $request): JsonResponse
    {
        $this->authorize('create', Quote::class);
        $res = $this->service->store($request->validated());
        return ResponseHelper::success(new QuoteResource($res), ModuleLangHelper::get($this->moduleName, 'store'));
    }

    /**
     * @OA\Get(
     *     path="/api/quotes/{id}",
     *     tags={"Quote"},
     *     summary="Show a quote",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Quote fetched successfully."),
     *             @OA\Property(property="result", ref="#/components/schemas/QuoteResource"),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     )
     * )
     */
    public function show(Quote $quote): JsonResponse
    {
        $this->authorize('view', Quote::class);
        $res = $this->service->show($quote);
        return ResponseHelper::success(new QuoteResource($res), ModuleLangHelper::get($this->moduleName, 'show'));
    }

    /**
     * @OA\Put(
     *     path="/api/quotes/{id}",
     *     tags={"Quote"},
     *     summary="Update a quote",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/UpdateQuoteRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Updated",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Quote updated."),
     *             @OA\Property(property="result", ref="#/components/schemas/QuoteResource"),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     )
     * )
     */
    public function update(Quote $quote, UpdateQuoteRequest $request): JsonResponse
    {
        $this->authorize('update', Quote::class);
        $res = $this->service->update($quote, $request->validated());
        return ResponseHelper::success(new QuoteResource($res), ModuleLangHelper::get($this->moduleName, 'update'));
    }

    /**
     * @OA\Delete(
     *     path="/api/quotes/{id}",
     *     tags={"Quote"},
     *     summary="Delete a quote",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=204,
     *         description="Deleted",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=204),
     *             @OA\Property(property="message", type="string", example="Quote deleted."),
     *             @OA\Property(property="result", type="null", example=null),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     )
     * )
     */
    public function destroy(DeleteMultipleRequest $request): JsonResponse
    {
        $this->authorize('delete', Quote::class);
        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroy($ids, $force);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'destroy'));
    }

    /**
     * @OA\Post(
     *     path="/api/quotes/{id}/send",
     *     tags={"Quote"},
     *     summary="Send quote to client",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=200,
     *         description="Sent",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Quote sent successfully."),
     *             @OA\Property(property="result", ref="#/components/schemas/QuoteResource"),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     )
     * )
     */
    public function send(Quote $data, Request $request): JsonResponse
    {
        // $this->authorize('update', $data);
        $res = $this->service->send($data, $request->all());
        return ResponseHelper::success(new QuoteResource($res), ModuleLangHelper::get($this->moduleName, 'send'));
    }

    /**
     * @OA\Put(
     *     path="/api/quotes/{id}/status",
     *     tags={"Quote"},
     *     summary="Update quote status",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", enum={"draft", "sent", "viewed", "accepted", "rejected", "expired", "revised"})
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Status updated",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Quote status updated."),
     *             @OA\Property(property="result", ref="#/components/schemas/QuoteResource")
     *         )
     *     )
     * )
     */
    public function updateStatus(Request $request, Quote $data): JsonResponse
    {
        $request->validate([
            'status' => ['required', 'string', Rule::enum(QuoteStatusEnum::class)],
        ]);

        // $this->authorize('update', $data);

        $status = QuoteStatusEnum::from($request->status);
        $res = $this->service->updateStatus($data, $status);

        return ResponseHelper::success(new QuoteResource($res), ModuleLangHelper::get($this->moduleName, 'update_status'));
    }

    /**
     * @OA\Post(
     *     path="/api/quotes/{id}/convert-to-invoice",
     *     tags={"Quote"},
     *     summary="Convert quote to invoice",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=200,
     *         description="Converted successfully",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Quote converted to invoice successfully."),
     *             @OA\Property(property="result", type="object",
     *                 @OA\Property(property="quote", ref="#/components/schemas/QuoteResource"),
     *                 @OA\Property(property="invoice", ref="#/components/schemas/InvoiceResource")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Quote not found"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Quote cannot be converted"
     *     )
     * )
     */
    public function convertToInvoice(Quote $quote): JsonResponse
    {
        // $this->authorize('convertToInvoice', $quote);

        if ($quote->status !== QuoteStatusEnum::ACCEPTED) {
            return ResponseHelper::error(
                ModuleLangHelper::get($this->moduleName, 'cannot_convert_not_accepted'),
                422
            );
        }

        $invoice = $this->service->convertToInvoice($quote);

        return ResponseHelper::success([
            'quote' => new QuoteResource($quote->fresh(['lead', 'quoteItems'])),
            'invoice' => new InvoiceResource($invoice),
        ], ModuleLangHelper::get($this->moduleName, 'converted_to_invoice_successfully'));
    }

    /**
     * @OA\Get(
     *     path="/api/quotes/statistics",
     *     tags={"Quote"},
     *     summary="Get quote statistics",
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Quote statistics fetched successfully."),
     *             @OA\Property(property="result", type="object")
     *         )
     *     )
     * )
     */
    public function statistics(): JsonResponse
    {
        $this->authorize('viewAny', Quote::class);
        $statistics = $this->service->statistics();
        return ResponseHelper::success($statistics, ModuleLangHelper::get($this->moduleName, 'statistics'));
    }

    /**
     * @OA\Get(
     *     path="/api/quotes/by-status",
     *     tags={"Quote"},
     *     summary="Get quotes by status",
     *     @OA\Parameter(
     *         name="status",
     *         in="query",
     *         required=true,
     *         @OA\Schema(type="string", enum={"draft", "sent", "viewed", "accepted", "rejected", "expired", "revised"})
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Quotes fetched successfully."),
     *             @OA\Property(property="result", type="array", @OA\Items(ref="#/components/schemas/QuoteResource"))
     *         )
     *     )
     * )
     */
    public function byStatus(Request $request): JsonResponse
    {
        $request->validate([
            'status' => ['required', 'string', 'in:' . implode(',', array_map(fn($case) => $case->value, QuoteStatusEnum::cases()))],
        ]);

        $this->authorize('viewAny', Quote::class);
        $status = QuoteStatusEnum::from($request->status);
        $quotes = $this->service->byStatus($status);

        return ResponseHelper::success(
            QuoteResource::collection($quotes),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    /**
     * @OA\Get(
     *     path="/api/quotes/expired",
     *     tags={"Quote"},
     *     summary="Get expired quotes",
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Expired quotes fetched successfully."),
     *             @OA\Property(property="result", type="array", @OA\Items(ref="#/components/schemas/QuoteResource"))
     *         )
     *     )
     * )
     */
    public function expired(): JsonResponse
    {
        $this->authorize('viewAny', Quote::class);
        $quotes = $this->service->expired();

        return ResponseHelper::success(
            QuoteResource::collection($quotes),
            ModuleLangHelper::get($this->moduleName, 'expired')
        );
    }

    /**
     * @OA\Get(
     *     path="/api/quotes/search",
     *     tags={"Quote"},
     *     summary="Search quotes",
     *     @OA\Parameter(
     *         name="q",
     *         in="query",
     *         required=true,
     *         @OA\Schema(type="string", minLength=2)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Search results fetched successfully."),
     *             @OA\Property(property="result", type="array", @OA\Items(ref="#/components/schemas/QuoteResource"))
     *         )
     *     )
     * )
     */
    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'q' => ['required', 'string', 'min:2'],
        ]);

        $this->authorize('viewAny', Quote::class);
        $quotes = $this->service->search($request->q);

        return ResponseHelper::success(
            QuoteResource::collection($quotes),
            ModuleLangHelper::get($this->moduleName, 'search')
        );
    }

    public function portalQuote($lead_id, $quote_id): JsonResponse
    {
        $res = $this->service->portalQuote($lead_id, $quote_id);
        return ResponseHelper::success(new PortalQuoteResource($res), ModuleLangHelper::get($this->moduleName, 'portal_quote'));
    }

    public function portalQuoteDownload($lead_id, $quote_id): StreamedResponse
    {
        $query = Quote::where('id', $quote_id)
            ->with(['leads.address', 'quoteItems.product', 'quoteLeads', 'quoteAddresses', 'company.latest_address'])
            ->whereHas('quoteLeads', function ($q) use ($lead_id) {
                $q->where('lead_id', $lead_id);
            })->first();

        if (!$query) {
            throw new TranslatableException(
                404,
                'api.ERROR.QUOTE.NOT_FOUND',
                'api.ERROR.QUOTE.NOT_FOUND'
            );
        }

        $quote = PdfStorageService::generateQuotePdf($query, false);
        $storage = Storage::disk('s3');
        $path = $quote->pdf_path ?: FileHelper::pathFromUrl($quote->pdf_url);

        if (!$path || !$storage->exists($path)) {
            $quote = PdfStorageService::generateQuotePdf($quote->fresh(), true);
            $path = $quote->pdf_path ?: FileHelper::pathFromUrl($quote->pdf_url);
        }

        if (!$path || !$storage->exists($path)) {
            throw new TranslatableException(
                404,
                'api.ERROR.QUOTE.NOT_FOUND',
                'api.ERROR.QUOTE.NOT_FOUND'
            );
        }

        $fileName = PdfStorageService::buildFileName('Quotation', $quote->quote_number, (string) $quote->id);

        return $storage->download($path, $fileName, ['Content-Type' => 'application/pdf']);
    }

    public function portalQuoteStatus($lead_id, $quote_id, Request $request): JsonResponse
    {
        $request = $request->validate([
            'status' => ['required', 'string', Rule::in([QuoteStatusEnum::ACCEPTED->value, QuoteStatusEnum::REJECTED->value])],
            'reject_reason' => ['nullable', 'string', 'max:65535'],
            'customer_signature' => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png,webp'],
        ]);
        $res = $this->service->portalQuoteStatus($lead_id, $quote_id, $request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'status_quote'));
    }

    public function portalQuoteRevision($lead_id, $quote_id, Request $request): JsonResponse
    {
        $request = $request->validate([
            'revision_note' => ['required', 'string', 'max:65535'],
        ]);
        $res = $this->service->portalQuoteRevision($lead_id, $quote_id, $request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'reject_quote'));
    }

    public function listPortalQuote(Lead $lead_id, Request $request): JsonResponse
    {
        $res = $this->service->listPortalQuote($lead_id, $request);

        return ResponseHelper::success(
            paginate_with_resource(QuoteResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }
}
