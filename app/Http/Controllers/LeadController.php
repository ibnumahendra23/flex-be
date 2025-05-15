<?php

namespace App\Http\Controllers;

use App\Http\Resources\Dashboard\LeadResource;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Requests\Dashboard\Lead\StoreLeadRequest;
use App\Http\Requests\Dashboard\Lead\UpdateLeadRequest;
use App\Services\Dashboard\LeadService;

use Illuminate\Support\Facades\Auth;

class LeadController extends Controller
{
    protected $service;
    protected string $moduleName = 'lead';

    public function __construct(LeadService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Lead::class);
        $res = $this->service->index($request);
        return ResponseHelper::success(
            paginate_with_resource(LeadResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLeadRequest $request): JsonResponse
    {
        $this->authorize('create', Lead::class);
        $res = $this->service->store($request->toDTO());
        return ResponseHelper::success(new LeadResource($res), ModuleLangHelper::get($this->moduleName, 'store'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Lead $data): JsonResponse
    {
        $this->authorize('view', $data);
        $res = $this->service->show($data);
        return ResponseHelper::success(new LeadResource($res), ModuleLangHelper::get($this->moduleName, 'show'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLeadRequest $request, Lead $data): JsonResponse
    {
        $this->authorize('update', $data);
        $res = $this->service->update($request->toDTO(), $data);
        return ResponseHelper::success(new LeadResource($res), ModuleLangHelper::get($this->moduleName, 'update'));
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request): JsonResponse
    {
        $this->authorize('destroy', Lead::class);
        $ids = $request->input('ids');
        $force = $request->input('force', false);
        $deletedLeads = $this->service->destroy($ids, $force);

        return ResponseHelper::success(
            LeadResource::collection($deletedLeads),
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }
}
