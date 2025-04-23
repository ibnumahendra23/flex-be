<?php

namespace App\Http\Controllers;

use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Services\ProjectService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    protected $service;
    protected string $moduleName = 'project';

    public function __construct(ProjectService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $projects = $this->service->index($request);
        return ResponseHelper::success(ProjectResource::collection($projects), ModuleLangHelper::get($this->moduleName, 'index'));
    }

    public function show($id)
    {
        $project = $this->service->show($id);
        return ResponseHelper::success(new ProjectResource($project), ModuleLangHelper::get($this->moduleName, 'show'));
    }

    public function store(StoreProjectRequest $request)
    {
        $project = $this->service->store($request->validated());
        return ResponseHelper::success(new ProjectResource($project), ModuleLangHelper::get($this->moduleName, 'store'));
    }

    public function update(UpdateProjectRequest $request, $id)
    {
        $project = $this->service->update($id, $request->validated());
        return ResponseHelper::success(new ProjectResource($project), ModuleLangHelper::get($this->moduleName, 'update'));
    }

    public function destroy($id)
    {
        $project = $this->service->destroy($id);
        return ResponseHelper::success(new ProjectResource($project), ModuleLangHelper::get($this->moduleName, 'destroy'));
    }
}
