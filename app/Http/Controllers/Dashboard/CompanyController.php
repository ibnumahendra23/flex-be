<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Resources\Dashboard\CompanyResource;
use App\Services\Dashboard\CompanyService;
use App\Http\Requests\Dashboard\Company\StoreCompanyRequest;
use App\Http\Requests\Dashboard\Company\UpdateCompanyRequest;


class CompanyController extends Controller
{
    protected string $moduleName = 'company';
    protected $service;

    public function __construct(CompanyService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request): JsonResponse
    {
        $res = $this->service->index($request);
        return ResponseHelper::success(
            paginate_with_resource(CompanyResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    public function show($id): JsonResponse
    {
        $res = $this->service->show($id);
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'show'));
    }

    public function store(StoreCompanyRequest $request): JsonResponse
    {
        $res = $this->service->store($request->validated());
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'store'));
    }

    public function update(UpdateCompanyRequest $request, $id): JsonResponse
    {
        dd($request->validated());
        $res = $this->service->update($id, $request->validated());
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'update'));
    }

    public function destroy($id): JsonResponse
    {
        $res = $this->service->destroy($id);
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'destroy'));
    }
}
