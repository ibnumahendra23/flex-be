<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Invoice\StoreInvoiceRequest;
use App\Http\Requests\Dashboard\Invoice\UpdateInvoiceRequest;
use App\Http\Resources\Dashboard\InvoiceResource;
use App\Services\Dashboard\InvoiceService;

class InvoiceController extends Controller
{
    protected $service;
    protected string $moduleName = 'invoice';

    public function __construct(InvoiceService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request): JsonResponse
    {
        $res = $this->service->index($request);
        return ResponseHelper::success(
            paginate_with_resource(InvoiceResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    public function store(StoreInvoiceRequest $request): JsonResponse
    {
        $res = $this->service->store($request->validated());
        return ResponseHelper::success(
            new InvoiceResource($res),
            ModuleLangHelper::get($this->moduleName, 'store')
        );
    }

    public function show(string $id): JsonResponse
    {
        $res = $this->service->show($id);
        return ResponseHelper::success(
            new InvoiceResource($res),
            ModuleLangHelper::get($this->moduleName, 'show')
        );
    }

    public function update(UpdateInvoiceRequest $request, string $id): JsonResponse
    {
        $res = $this->service->update($id, $request->validated());
        return ResponseHelper::success(
            new InvoiceResource($res),
            ModuleLangHelper::get($this->moduleName, 'update')
        );
    }

    public function destroy(string $id): JsonResponse
    {
        $this->service->destroy($id);
        return ResponseHelper::success(
            null,
            ModuleLangHelper::get($this->moduleName, 'destroy')
        );
    }

    public function sendInvoice(string $id): JsonResponse
    {
        $res = $this->service->sendInvoice($id);
        return ResponseHelper::success(
            new InvoiceResource($res),
            ModuleLangHelper::get($this->moduleName, 'send')
        );
    }

    public function updateStatus(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:draft,sent,viewed,paid,overdue,cancelled'
        ]);

        $res = $this->service->updateStatus($id, $request->status);
        return ResponseHelper::success(
            new InvoiceResource($res),
            ModuleLangHelper::get($this->moduleName, 'status_update')
        );
    }
}
