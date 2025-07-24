<?php

namespace App\Http\Controllers\Dashboard;

use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Pipeline\StorePipelineCardRequest;
use App\Http\Requests\Dashboard\Pipeline\UpdatePipelineCardRequest;
use App\Http\Requests\DeleteMultipleRequest;
use App\Http\Resources\Dashboard\PipelineCardResource;
use App\Models\PipelineCard;
use App\Services\Dashboard\PipelineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
}
