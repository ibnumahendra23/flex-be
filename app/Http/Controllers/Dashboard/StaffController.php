<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\FeatureStatusEnum;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\RequestFeature\StoreRequestFeatureCommentsRequest;
use App\Http\Requests\Dashboard\RequestFeature\StoreRequestFeatureRequest;
use App\Http\Requests\DeleteMultipleRequest;
use App\Http\Resources\Dashboard\RequestFeatureCommentResource;
use App\Http\Resources\Dashboard\RequestFeatureResource;
use App\Models\RequestFeature;
use App\Services\Dashboard\StaffService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    protected $service;
    protected string $moduleName = 'staff';

    public function __construct(StaffService $staffService)
    {
        $this->service = $staffService;
    }

    // ===================================== Request Features =====================================\\
    public function listRequestFeatures(Request $request): JsonResponse
    {
        $this->authorize('view', RequestFeature::class);
        $res = $this->service->listRequestFeatures($request);

        return ResponseHelper::success(
            paginate_with_resource(RequestFeatureResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'list')
        );
    }
    public function storeRequestFeature(StoreRequestFeatureRequest $request): JsonResponse
    {
        $this->authorize('create', RequestFeature::class);
        $res = $this->service->storeRequestFeature($request->validated());
        return ResponseHelper::success(new RequestFeatureResource($res), ModuleLangHelper::get($this->moduleName, 'store'));
    }
    public function reactionRequestFeature(RequestFeature $data, Request $request): JsonResponse
    {
        $request = $request->validate([
            'reaction' => 'required|in:like,dislike'
        ]);
        $res = $this->service->reactionRequestFeature($data, $request);
        return ResponseHelper::success(new RequestFeatureResource($res), ModuleLangHelper::get($this->moduleName, 'store'));
    }

    public function showRequestFeature(RequestFeature $data): JsonResponse
    {
        $this->authorize('view', RequestFeature::class);
        $res = $this->service->showRequestFeature($data);
        return ResponseHelper::success(new RequestFeatureResource($res), ModuleLangHelper::get($this->moduleName, 'show'));
    }

    /**
     * update dari sisi user
     */
    public function updateRequestFeature(RequestFeature $data, StoreRequestFeatureRequest $request): JsonResponse
    {
        $this->authorize('update', RequestFeature::class);
        $res = $this->service->updateRequestFeature($data, $request->validated());
        return ResponseHelper::success(new RequestFeatureResource($res), ModuleLangHelper::get($this->moduleName, 'update'));
    }

    /**
     * update status dari sisi admin
     */
    public function updateStatusRequestFeature(RequestFeature $data, Request $request): JsonResponse
    {
        $this->authorize('update', RequestFeature::class);
        $request->validate([
            'status' => ['required', Rule::in(FeatureStatusEnum::values())],
        ]);
        $res = $this->service->updateRequestFeature($data, $request);
        return ResponseHelper::success(new RequestFeatureResource($res), ModuleLangHelper::get($this->moduleName, 'update'));
    }

    public function destroyRequestFeature(DeleteMultipleRequest $request): JsonResponse
    {
        $this->authorize('delete', RequestFeature::class);
        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyRequestFeature($ids, $force);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'destroy'));
    }

    public function listRequestFeatureComments(RequestFeature $data, Request $request): JsonResponse
    {
        $res = $this->service->listRequestFeatureComments($data, $request);

        return ResponseHelper::success(
            paginate_with_resource(RequestFeatureCommentResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'comment')
        );
    }
    public function storeRequestFeatureComments(RequestFeature $data, StoreRequestFeatureCommentsRequest $request): JsonResponse
    {
        $res = $this->service->storeRequestFeatureComments($data, $request->validated());
        return ResponseHelper::success(new RequestFeatureCommentResource($res), ModuleLangHelper::get($this->moduleName, 'comment'));
    }
}
