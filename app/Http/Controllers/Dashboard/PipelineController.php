<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\PipelineCategoryEnum;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Pipeline\StorePipelineCardRequest;
use App\Http\Requests\Dashboard\Pipeline\StorePipelineRequest;
use App\Http\Requests\Dashboard\Pipeline\UpdatePipelineCardRequest;
use App\Http\Requests\Dashboard\Pipeline\UpdatePipelineRequest;
use App\Http\Requests\DeleteMultipleRequest;
use App\Http\Resources\Dashboard\PipelineCardResource;
use App\Http\Resources\Dashboard\PipelineDetailResource;
use App\Http\Resources\Dashboard\PipelineDocumentResource;
use App\Http\Resources\Dashboard\PipelineNoteResource;
use App\Http\Resources\Dashboard\PipelineResource;
use App\Models\Pipeline;
use App\Models\PipelineCard;
use App\Services\Dashboard\PipelineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PipelineController extends Controller
{
    protected $service;
    protected string $moduleName = 'pipeline';

    public function __construct(PipelineService $pipelineService)
    {
        $this->service = $pipelineService;
    }

    public function listPipelineCard(Request $request): JsonResponse
    {
        $res = $this->service->listPipelineCard($request);

        return ResponseHelper::success(
            paginate_with_resource(PipelineCardResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'card_list')
        );
    }

    public function storePipelineCard(StorePipelineCardRequest $request): JsonResponse
    {
        $res = $this->service->storePipelineCard($request->validated());
        return ResponseHelper::success(new PipelineCardResource($res), ModuleLangHelper::get($this->moduleName, 'card_store'));
    }

    public function destroyPipelineCard(DeleteMultipleRequest $request): JsonResponse
    {
        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyPipelineCard($ids, $force);

        return ResponseHelper::success(
            PipelineCardResource::collection($res),
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    public function updatePipelineCard(UpdatePipelineCardRequest $request, PipelineCard $data): JsonResponse
    {
        // $this->authorize('update', $data);
        $res = $this->service->updatePipelineCard($data, $request->validated());
        return ResponseHelper::success(new PipelineCardResource($res), ModuleLangHelper::get($this->moduleName, 'card_update'));
    }

    //=================================== Pipeline ================================\\
    public function categoryPipelines(): JsonResponse
    {
        $res = array_map(function ($item) {
            $name = strtolower(str_replace('_', ' ', $item->name));
            return [
                'value' => $item->value,
                'label' => ucfirst($name),
            ];
        }, PipelineCategoryEnum::cases());

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'list')
        );
    }
    public function listPipelines(PipelineCard $data, Request $request): JsonResponse
    {
        $this->authorize('view', Pipeline::class);
        $res = $this->service->listPipelines($data, $request);

        return ResponseHelper::success(
            paginate_with_resource(PipelineResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'list')
        );
    }

    public function showPipelines(Pipeline $data): JsonResponse
    {
        $this->authorize('view', Pipeline::class);
        $res = $this->service->showPipelines($data);
        return ResponseHelper::success(new PipelineDetailResource($res), ModuleLangHelper::get($this->moduleName, 'show'));
    }

    public function storePipelines(StorePipelineRequest $request): JsonResponse
    {
        $this->authorize('create', Pipeline::class);
        $res = $this->service->storePipelines($request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store'));
    }
    public function destroyPipelines(DeleteMultipleRequest $request): JsonResponse
    {
        $this->authorize('delete', Pipeline::class);
        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyPipelines($ids, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    public function updatePipelines(UpdatePipelineRequest $request, Pipeline $data): JsonResponse
    {
        $this->authorize('update', Pipeline::class);
        $res = $this->service->updatePipelines($data, $request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'update'));
    }

    //=================================== Pipeline Note ================================\\
    public function listNotesPipelines(Pipeline $data, Request $request): JsonResponse
    {
        $res = $this->service->listNotesPipelines($data, $request);

        return ResponseHelper::success(
            paginate_with_resource(PipelineNoteResource::class, $res),
            ModuleLangHelper::get($this->moduleName, '')
        );
    }
    public function storeNotesPipelines(Pipeline $data, Request $request): JsonResponse
    {
        $request = $request->validate([
            'notes' => ['required', 'string', 'max:1000'],
        ]);
        $res = $this->service->storeNotesPipelines($data, $request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store'));
    }
    public function destroyNotesPipelines(Pipeline $data, DeleteMultipleRequest $request): JsonResponse
    {
        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyNotesPipelines($data, $ids, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    //=================================== Pipeline Document ================================\\
    public function listDocumentsPipelines(Pipeline $data, Request $request): JsonResponse
    {
        $res = $this->service->listDocumentsPipelines($data, $request);

        return ResponseHelper::success(
            paginate_with_resource(PipelineDocumentResource::class, $res),
            ModuleLangHelper::get($this->moduleName, '')
        );
    }
    public function storeDocumentsPipelines(Pipeline $data, Request $request): JsonResponse
    {
        $request = $request->validate([
            'type' => ['required', 'string', Rule::in(['agreement', 'invoice', 'quote'])],
            'type_id' => ['nullable', 'array'],
            'documents' => ['nullable', 'array'],
            'documents.*' => ['file', 'max:2048', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx'],
        ]);

        $res = $this->service->storeDocumentsPipelines($data, $request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store'));
    }
    public function destroyDocumentsPipelines(Pipeline $data, DeleteMultipleRequest $request): JsonResponse
    {
        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyDocumentsPipelines($data, $ids, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }
}
