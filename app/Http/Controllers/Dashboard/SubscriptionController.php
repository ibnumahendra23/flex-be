<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\SubscriptionService;
use App\Helpers\ResponseHelper;
use App\Helpers\ModuleLangHelper;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\Dashboard\SubscriptionResource;

class SubscriptionController extends Controller
{
    protected $service;
    protected string $moduleName = 'subscription';

    public function __construct(SubscriptionService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request): JsonResponse
    {
        $res = $this->service->index($request);
        return ResponseHelper::success(
            paginate_with_resource(SubscriptionResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    public function show($id): JsonResponse
    {
        $res = $this->service->show($id);
        return ResponseHelper::success(new SubscriptionResource($res), ModuleLangHelper::get($this->moduleName, 'show'));
    }

    // public function store(StoreProjectRequest $request): JsonResponse
    // {
    //     $res = $this->service->store($request->toDTO());
    //     return ResponseHelper::success(new ProjectResource($res), ModuleLangHelper::get($this->moduleName, 'store'));
    // }

    // public function update(UpdateProjectRequest $request, $id): JsonResponse
    // {
    //     $res = $this->service->update($id, $request->toDTO());
    //     return ResponseHelper::success(new ProjectResource($res), ModuleLangHelper::get($this->moduleName, 'update'));
    // }

    // public function destroy($id): JsonResponse
    // {
    //     $res = $this->service->destroy($id);
    //     return ResponseHelper::success(new ProjectResource($res), ModuleLangHelper::get($this->moduleName, 'destroy'));
    // }
}
