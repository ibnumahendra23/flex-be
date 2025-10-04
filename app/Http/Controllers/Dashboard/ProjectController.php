<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Project\StoreProjectAppoinmentRequest;
use App\Http\Requests\Dashboard\Project\StoreProjectCostRequest;
use App\Http\Requests\Dashboard\Project\StoreProjectDocumentRequest;
use App\Http\Requests\Dashboard\Project\StoreProjectLeadRequest;
use App\Http\Requests\Dashboard\Project\StoreProjectNoteRequest;
use App\Http\Requests\Dashboard\Project\StoreProjectPhotoRequest;
use App\Http\Requests\Dashboard\Project\StoreProjectRequest;
use App\Http\Requests\Dashboard\Project\StoreProjectTaskRequest;
use App\Http\Requests\Dashboard\Project\StoreProjectUserRequest;
use App\Http\Requests\Dashboard\Project\UpdateProjectRequest;
use App\Http\Requests\DeleteMultipleRequest;
use App\Http\Resources\AgreementResource;
use App\Http\Resources\Dashboard\InvoiceResource;
use App\Http\Resources\Dashboard\ProjectAppoinmentResource;
use App\Http\Resources\Dashboard\ProjectCostResource;
use App\Http\Resources\Dashboard\ProjectDocumentResource;
use App\Http\Resources\Dashboard\ProjectLeadResource;
use App\Http\Resources\Dashboard\ProjectNoteResource;
use App\Http\Resources\Dashboard\ProjectOverviewResource;
use App\Http\Resources\Dashboard\ProjectPhotoResource;
use App\Http\Resources\Dashboard\ProjectResource;
use App\Http\Resources\Dashboard\ProjectTaskResource;
use App\Http\Resources\Dashboard\ProjectUserResource;
use App\Http\Resources\Dashboard\QuoteResource;
use App\Models\Project;
use App\Models\ProjectNote;
use App\Services\Dashboard\ProjectService;

/**
 * @OA\Tag(
 *     name="Project",
 *     description="Project management endpoints"
 * )
 */
class ProjectController extends Controller
{
    protected $service;
    protected string $moduleName = 'project';

    public function __construct(ProjectService $service)
    {
        $this->service = $service;
    }

    /**
     * @OA\Get(
     *     path="/api/project",
     *     tags={"Project"},
     *     summary="List all projects",
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean"),
     *             @OA\Property(property="code", type="integer"),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="result", type="object",
     *                 @OA\Property(property="data", type="array", @OA\Items(
     *                     @OA\Property(property="id", type="string"),
     *                     @OA\Property(property="name", type="string"),
     *                     @OA\Property(property="description", type="string"),
     *                     @OA\Property(property="status", type="string"),
     *                     @OA\Property(property="status_label", type="string"),
     *                     @OA\Property(property="created_at", type="string"),
     *                     @OA\Property(property="updated_at", type="string")
     *                 ))
     *             ),
     *             @OA\Property(property="errors", type="object", nullable=true)
     *         )
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('view', Project::class);
        $res = $this->service->index($request);
        return ResponseHelper::success(
            paginate_with_resource(ProjectResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    public function listSells(Project $data, Request $request): JsonResponse
    {
        $type = $request->query('type', 'quote');

        $res = $this->service->listSells($data, $request);

        return match ($type) {
            'quote' => ResponseHelper::success(paginate_with_resource(QuoteResource::class, $res), ModuleLangHelper::get($this->moduleName, 'index')),
            'invoice' => ResponseHelper::success(paginate_with_resource(InvoiceResource::class, $res), ModuleLangHelper::get($this->moduleName, 'index')),
            'agreement' => ResponseHelper::success(paginate_with_resource(AgreementResource::class, $res), ModuleLangHelper::get($this->moduleName, 'index')),
        };
    }

    public function listSummary()
    {
        $res = $this->service->listSummary();
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'listSummary'));
    }

    /**
     * @OA\Get(
     *     path="/api/project/{id}",
     *     tags={"Project"},
     *     summary="Show a project",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean"),
     *             @OA\Property(property="code", type="integer"),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="result", type="object",
     *                 @OA\Property(property="id", type="string"),
     *                 @OA\Property(property="name", type="string"),
     *                 @OA\Property(property="description", type="string"),
     *                 @OA\Property(property="status", type="string"),
     *                 @OA\Property(property="status_label", type="string"),
     *                 @OA\Property(property="created_at", type="string"),
     *                 @OA\Property(property="updated_at", type="string")
     *             ),
     *             @OA\Property(property="errors", type="object", nullable=true)
     *         )
     *     )
     * )
     */
    public function show($id): JsonResponse
    {
        $this->authorize('view', Project::class);
        $res = $this->service->show($id);
        return ResponseHelper::success(new ProjectResource($res), ModuleLangHelper::get($this->moduleName, 'show'));
    }

    /**
     * @OA\Post(
     *     path="/api/project",
     *     tags={"Project"},
     *     summary="Create a new project",
     *     @OA\RequestBody(required=true, @OA\MediaType(mediaType="application/json")),
     *     @OA\Response(
     *         response=200,
     *         description="Created",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean"),
     *             @OA\Property(property="code", type="integer"),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="result", type="object",
     *                 @OA\Property(property="id", type="string"),
     *                 @OA\Property(property="name", type="string"),
     *                 @OA\Property(property="description", type="string"),
     *                 @OA\Property(property="status", type="string"),
     *                 @OA\Property(property="status_label", type="string"),
     *                 @OA\Property(property="created_at", type="string"),
     *                 @OA\Property(property="updated_at", type="string")
     *             ),
     *             @OA\Property(property="errors", type="object", nullable=true)
     *         )
     *     )
     * )
     */
    public function store(StoreProjectRequest $request): JsonResponse
    {
        $this->authorize('create', Project::class);
        $res = $this->service->store($request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store'));
    }

    /**
     * @OA\Put(
     *     path="/api/project/{id}",
     *     tags={"Project"},
     *     summary="Update a project",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\RequestBody(required=true, @OA\MediaType(mediaType="application/json")),
     *     @OA\Response(
     *         response=200,
     *         description="Updated",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean"),
     *             @OA\Property(property="code", type="integer"),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="result", type="object",
     *                 @OA\Property(property="id", type="string"),
     *                 @OA\Property(property="name", type="string"),
     *                 @OA\Property(property="description", type="string"),
     *                 @OA\Property(property="status", type="string"),
     *                 @OA\Property(property="status_label", type="string"),
     *                 @OA\Property(property="created_at", type="string"),
     *                 @OA\Property(property="updated_at", type="string")
     *             ),
     *             @OA\Property(property="errors", type="object", nullable=true)
     *         )
     *     )
     * )
     */
    public function update(UpdateProjectRequest $request, Project $data): JsonResponse
    {
        $this->authorize('update', Project::class);
        $res = $this->service->update($data, $request->validated());
        return ResponseHelper::success(new ProjectResource($res), ModuleLangHelper::get($this->moduleName, 'update'));
    }

    /**
     * @OA\Delete(
     *     path="/api/project/{id}",
     *     tags={"Project"},
     *     summary="Delete a project",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=200,
     *         description="Deleted",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean"),
     *             @OA\Property(property="code", type="integer"),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="result", type="object", nullable=true),
     *             @OA\Property(property="errors", type="object", nullable=true)
     *         )
     *     )
     * )
     */
    public function destroy(DeleteMultipleRequest $request): JsonResponse
    {
        $this->authorize('delete', Project::class);

        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroy($ids, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    //------------------------------ Tab Overview ---------------------------------- \\
    public function listProjectNote(Request $request, Project $data): JsonResponse
    {
        $res = $this->service->listProjectNote($data, $request);
        return ResponseHelper::success(
            paginate_with_resource(ProjectNoteResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }
    public function storeProjectNote(StoreProjectNoteRequest $request, Project $data): JsonResponse
    {
        $res = $this->service->storeProjectNote($data, $request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store_project_note'));
    }

    public function overviewProject(Project $data)
    {
        $res = $this->service->overviewProject($data);
        return ResponseHelper::success(new ProjectOverviewResource($res), ModuleLangHelper::get($this->moduleName, 'store_project_note'));
    }
    public function detailSummary(Project $data)
    {
        $res = $this->service->detailSummary($data);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store_project_note'));
    }

    public function listProjectTasks(Request $request, Project $data): JsonResponse
    {
        $res = $this->service->listProjectTasks($data, $request);
        return ResponseHelper::success(
            paginate_with_resource(ProjectTaskResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index_project_task')
        );
    }
    public function storeProjectTasks(StoreProjectTaskRequest $request, Project $data): JsonResponse
    {
        $res = $this->service->storeProjectTasks($data, $request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store_project_task'));
    }

    public function updateProjectTasks(StoreProjectTaskRequest $request, Project $data): JsonResponse
    {
        $res = $this->service->updateProjectTasks($data, $request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store_project_task'));
    }
    public function destroyProjectTasks(DeleteMultipleRequest $request): JsonResponse
    {
        // $this->authorize('destroy', Project::class);

        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyProjectTasks($ids, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    public function listProjectUsers(Request $request, Project $data): JsonResponse
    {
        $res = $this->service->listProjectUsers($data, $request);
        return ResponseHelper::success(
            paginate_with_resource(ProjectUserResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index_project_user')
        );
    }

    public function storeProjectUsers(StoreProjectUserRequest $request, Project $data): JsonResponse
    {
        $res = $this->service->storeProjectUsers($data, $request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store_project_user'));
    }

    public function destroyProjectUsers(DeleteMultipleRequest $request): JsonResponse
    {
        // $this->authorize('destroy', Project::class);

        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyProjectUsers($ids, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }


    public function listProjectPhotos(Request $request, Project $data): JsonResponse
    {
        $res = $this->service->listProjectPhotos($data, $request);
        return ResponseHelper::success(
            paginate_with_resource(ProjectPhotoResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index_project_photo')
        );
    }

    public function storeProjectPhotos(StoreProjectPhotoRequest $request, Project $data): JsonResponse
    {
        $res = $this->service->storeProjectPhotos($data, $request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store_project_photo'));
    }

    public function destroyProjectPhotos(DeleteMultipleRequest $request): JsonResponse
    {
        // $this->authorize('destroy', Project::class);

        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyProjectPhotos($ids, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    public function listProjectDocuments(Request $request, Project $data): JsonResponse
    {
        $res = $this->service->listProjectDocuments($data, $request);
        return ResponseHelper::success(
            paginate_with_resource(ProjectDocumentResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index_project_documents')
        );
    }

    public function storeProjectDocuments(StoreProjectDocumentRequest $request, Project $data): JsonResponse
    {
        $res = $this->service->storeProjectDocuments($data, $request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store_project_documents'));
    }

    public function destroyProjectDocuments(DeleteMultipleRequest $request): JsonResponse
    {
        // $this->authorize('destroy', Project::class);

        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyProjectDocuments($ids, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    public function listProjectAppointments(Request $request, Project $data): JsonResponse
    {
        $res = $this->service->listProjectAppointments($data, $request);
        return ResponseHelper::success(
            paginate_with_resource(ProjectAppoinmentResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index_project_appointments')
        );
    }

    public function storeProjectAppointments(StoreProjectAppoinmentRequest $request, Project $data): JsonResponse
    {
        $res = $this->service->storeProjectAppointments($data, $request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store_project_appointments'));
    }

    public function destroyProjectAppointments(DeleteMultipleRequest $request): JsonResponse
    {
        // $this->authorize('destroy', Project::class);

        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyProjectAppointments($ids, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    public function listProjectCosts(Request $request, Project $data): JsonResponse
    {
        $res = $this->service->listProjectCosts($data, $request);
        return ResponseHelper::success(
            paginate_with_resource(ProjectCostResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index_project_costs')
        );
    }

    public function storeProjectCosts(StoreProjectCostRequest $request, Project $data): JsonResponse
    {
        $res = $this->service->storeProjectCosts($data, $request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store_project_costs'));
    }

    public function destroyProjectCosts(DeleteMultipleRequest $request): JsonResponse
    {
        // $this->authorize('destroy', Project::class);

        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyProjectCosts($ids, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    public function listProjectLeads(Request $request, Project $data): JsonResponse
    {
        $res = $this->service->listProjectLeads($data, $request);
        return ResponseHelper::success(
            paginate_with_resource(ProjectLeadResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index_project_leads')
        );
    }

    public function storeProjectLeads(StoreProjectLeadRequest $request, Project $data): JsonResponse
    {
        $res = $this->service->storeProjectLeads($data, $request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store_project_leads'));
    }

    public function destroyProjectLeads(DeleteMultipleRequest $request): JsonResponse
    {
        // $this->authorize('destroy', Project::class);

        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyProjectLeads($ids, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    public function profitCalculation(Project $data): JsonResponse
    {
        $res = $this->service->profitCalculation($data);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'profit_calculation'));
    }
}
