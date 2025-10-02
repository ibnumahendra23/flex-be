<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Resources\Dashboard\LeadResource;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Requests\Dashboard\Lead\StoreLeadRequest;
use App\Http\Requests\Dashboard\Lead\UpdateLeadRequest;
use App\Http\Requests\DeleteMultipleRequest;
use App\Services\Dashboard\LeadService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Lead\StoreLeadDocumentRequest;
use App\Http\Requests\Dashboard\Lead\StoreLeadNoteRequest;
use App\Http\Resources\Dashboard\LeadActivityResource;
use App\Http\Resources\Dashboard\LeadDetailResource;
use App\Http\Resources\Dashboard\LeadDocumentResource;
use App\Http\Resources\Dashboard\LeadNoteResource;
use App\Http\Resources\Dashboard\LeadReviewResource;
use App\Traits\EmployeeHasPermission;

/**
 * @OA\Tag(
 *     name="Lead",
 *     description="Lead management endpoints"
 * )
 */
class LeadController extends Controller
{
    protected $service;
    protected string $moduleName = 'lead';

    // use EmployeeHasPermission;

    public function __construct(LeadService $service)
    {
        $this->service = $service;
    }

    /**
     * @OA\Get(
     *     path="/api/lead",
     *     tags={"Lead"},
     *     summary="List all leads",
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Leads fetched successfully."),
     *             @OA\Property(property="result", type="object",
     *                 @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/LeadResource")),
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
        $this->authorize('view', Lead::class);
        $res = $this->service->index($request);
        return ResponseHelper::success(
            paginate_with_resource(LeadResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    /**
     * @OA\Post(
     *     path="/api/lead",
     *     tags={"Lead"},
     *     summary="Create a new lead",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/StoreLeadRequest")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Created",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=201),
     *             @OA\Property(property="message", type="string", example="Lead created."),
     *             @OA\Property(property="result", ref="#/components/schemas/LeadResource"),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     )
     * )
     */
    public function store(StoreLeadRequest $request): JsonResponse
    {
        $this->authorize('create', Lead::class);
        $res = $this->service->store($request->validated());
        return ResponseHelper::success(new LeadResource($res), ModuleLangHelper::get($this->moduleName, 'store'));
    }

    /**
     * @OA\Get(
     *     path="/api/lead/{id}",
     *     tags={"Lead"},
     *     summary="Show a lead",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Lead fetched successfully."),
     *             @OA\Property(property="result", ref="#/components/schemas/LeadResource"),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     )
     * )
     */
    public function show(Lead $data): JsonResponse
    {
        $this->authorize('view', Lead::class);
        $res = $this->service->show($data);
        return ResponseHelper::success(new LeadDetailResource($res), ModuleLangHelper::get($this->moduleName, 'show'));
    }

    /**
     * @OA\Put(
     *     path="/api/lead/{id}",
     *     tags={"Lead"},
     *     summary="Update a lead",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/UpdateLeadRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Updated",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Lead updated."),
     *             @OA\Property(property="result", ref="#/components/schemas/LeadResource"),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     )
     * )
     */
    public function update(UpdateLeadRequest $request, Lead $data): JsonResponse
    {
        $this->authorize('update', Lead::class);

        $res = $this->service->update($data, $request->validated());
        return ResponseHelper::success(new LeadResource($res), ModuleLangHelper::get($this->moduleName, 'update'));
    }

    /**
     * @OA\Delete(
     *     path="/api/lead/{id}",
     *     tags={"Lead"},
     *     summary="Delete a lead",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=204,
     *         description="Deleted",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=204),
     *             @OA\Property(property="message", type="string", example="Lead deleted."),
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
        $this->authorize('delete', Lead::class);

        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroy($ids, $force);

        return ResponseHelper::success(
            LeadResource::collection($res),
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    public function detailSummary(Lead $data): JsonResponse
    {
        // $this->authorize('view', $data);
        $res = $this->service->detailSummary($data);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'detail_summary'));
    }

    // ==================================== Lead Notes ==================================\\
    public function listLeadNotes(Request $request, Lead $data): JsonResponse
    {
        $res = $this->service->listLeadNotes($data, $request);
        return ResponseHelper::success(
            paginate_with_resource(LeadNoteResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index_lead_note')
        );
    }
    public function storeLeadNote(StoreLeadNoteRequest $request, Lead $data): JsonResponse
    {
        $res = $this->service->storeLeadNote($data, $request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store_lead_note'));
    }

    public function destroyLeadNotes(Lead $data, DeleteMultipleRequest $request): JsonResponse
    {
        // $this->authorize('destroy', Lead::class);

        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyLeadNotes($data, $ids, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    // ==================================== Lead Documents ==================================\\
    public function listLeadDocuments(Request $request, Lead $data): JsonResponse
    {
        $res = $this->service->listLeadDocuments($data, $request);
        return ResponseHelper::success(
            paginate_with_resource(LeadDocumentResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index_lead_document')
        );
    }
    public function storeLeadDocument(StoreLeadDocumentRequest $request, Lead $data): JsonResponse
    {
        $res = $this->service->storeLeadDocument($data, $request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store_lead_document'));
    }

    public function destroyLeadDocuments(Lead $data, DeleteMultipleRequest $request): JsonResponse
    {
        // $this->authorize('destroy', Lead::class);

        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyLeadDocuments($data, $ids, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    public function listActivities(Request $request, Lead $data): JsonResponse
    {
        $res = $this->service->listActivities($data, $request);
        return ResponseHelper::success(
            paginate_with_resource(LeadActivityResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index_lead_activity')
        );
    }

    // ==================================== Lead Reviews ==================================\\
    public function listReview(Lead $data, Request $request): JsonResponse
    {
        $res = $this->service->listReview($data, $request);
        return ResponseHelper::success(
            paginate_with_resource(LeadReviewResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index_lead_review')
        );
    }
}
