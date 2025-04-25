<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Project\StoreProjectRequest;
use App\Http\Requests\Dashboard\Project\UpdateProjectRequest;
use App\Http\Resources\BaseCollection;
use App\Http\Resources\Dashboard\ProjectResource;
use App\Services\Dashboard\ProjectService;

class ProjectController extends Controller
{
    protected $service;
    protected string $moduleName = 'project';

    public function __construct(ProjectService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request): JsonResponse
    {
        $res = $this->service->index($request);
        return ResponseHelper::success(
            paginate_with_resource(ProjectResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    public function show($id): JsonResponse
    {
        $res = $this->service->show($id);
        return ResponseHelper::success(new ProjectResource($res), ModuleLangHelper::get($this->moduleName, 'show'));
    }

    public function store(StoreProjectRequest $request): JsonResponse
    {
        $res = $this->service->store($request->toDTO());
        return ResponseHelper::success(new ProjectResource($res), ModuleLangHelper::get($this->moduleName, 'store'));
    }

    public function update(UpdateProjectRequest $request, $id): JsonResponse
    {
        $res = $this->service->update($id, $request->toDTO());
        return ResponseHelper::success(new ProjectResource($res), ModuleLangHelper::get($this->moduleName, 'update'));
    }

    public function destroy($id): JsonResponse
    {
        $res = $this->service->destroy($id);
        return ResponseHelper::success(new ProjectResource($res), ModuleLangHelper::get($this->moduleName, 'destroy'));
    }
}
