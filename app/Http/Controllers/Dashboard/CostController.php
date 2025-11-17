<?php

namespace App\Http\Controllers\Dashboard;

use App\Exports\CostExport;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Cost\StoreCostRequest;
use App\Http\Requests\Dashboard\Cost\UpdateCostRequest;
use App\Http\Requests\DeleteMultipleRequest;
use App\Http\Resources\Dashboard\CostAttachmentResource;
use App\Http\Resources\Dashboard\CostResource;
use App\Models\Cost;
use App\Services\Dashboard\CostService;
use App\Services\OpenAiCostService;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Imagick;
use Maatwebsite\Excel\Facades\Excel;

class CostController extends Controller
{
    protected $service;
    protected $openAiCostService;
    protected string $moduleName = 'cost';

    public function __construct(CostService $costService, OpenAiCostService $openAiCostService)
    {
        $this->service = $costService;
        $this->openAiCostService = $openAiCostService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('view', Cost::class);
        $res = $this->service->index($request);

        return ResponseHelper::success(
            paginate_with_resource(CostResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCostRequest $request)
    {
        $this->authorize('create', Cost::class);
        $res = $this->service->store($request->validated());

        return ResponseHelper::success(
            new CostResource($res),
            ModuleLangHelper::get($this->moduleName, 'store')
        );
    }

    public function storeCostByAi(Request $request): JsonResponse
    {
        $request->validate([
            'project_id' => 'nullable|uuid',
            'attachments' => 'required|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
        ]);
        $file = $request->file('attachments');

        $fileContent = $file->get();
        $mimeType = $file->getMimeType();

        if ($mimeType === 'application/pdf') {
            if (!extension_loaded('imagick')) {
                return ResponseHelper::error(null, ModuleLangHelper::get($this->moduleName, 'store'), [
                    'PDF conversie wordt niet ondersteund op deze server.'
                ], 500);
            }

            $imagick = new \Imagick();
            $imagick->setResolution(200, 200);
            $imagick->readImageBlob($fileContent);
            $imagick->setIteratorIndex(0);
            $imagick->setImageFormat('png');
            $fileContent = $imagick->getImageBlob();
            $mimeType = 'image/png';
        }

        // 2. Encode file menjadi base64 untuk dikirim ke OpenAI
        $base64Image = base64_encode($fileContent);

        $responseByAi = $this->openAiCostService->createCostFromAi($base64Image, $mimeType);

        $res = $this->service->storeCostByAi($responseByAi, $request->all());

        return ResponseHelper::success(
            new CostResource($res),
            ModuleLangHelper::get($this->moduleName, 'store')
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Cost $data): JsonResponse
    {
        $this->authorize('view', Cost::class);
        $res = $this->service->show($data);

        return ResponseHelper::success(
            new CostResource($res),
            ModuleLangHelper::get($this->moduleName, 'show')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Cost $data, UpdateCostRequest $request)
    {
        $this->authorize('update', Cost::class);
        $res = $this->service->update($data, $request->validated());

        return ResponseHelper::success(
            new CostResource($res),
            ModuleLangHelper::get($this->moduleName, 'update')
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeleteMultipleRequest $request): JsonResponse
    {
        $this->authorize('delete', Cost::class);

        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroy($ids, $force);

        return ResponseHelper::success(
            CostResource::collection($res),
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    public function removeProject(Cost $data): JsonResponse
    {
        $res = $this->service->update($data, ['project_id' => null]);

        return ResponseHelper::success(
            new CostResource($res),
            ModuleLangHelper::get($this->moduleName, 'removeProject')
        );
    }

    public function attachments(Cost $data, Request $request): JsonResponse
    {
        $validated = $request->validate([
            'urls' => ['nullable', 'array'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'max:2048', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx'],
        ]);
        $res = $this->service->attachments($data, $validated);

        return ResponseHelper::success(
            new CostResource($res),
            ModuleLangHelper::get($this->moduleName, 'attachments')
        );
    }

    public function export(Request $request)
    {
        $costs = $request->all();

        return Excel::download(new CostExport($costs), 'costs_' . now()->format('Y_m_d_H_i_s') . '.xlsx');
    }

    public function listAttachments(Cost $data, Request $request): JsonResponse
    {
        $res = $this->service->listAttachments($data, $request);

        return ResponseHelper::success(
            paginate_with_resource(CostAttachmentResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }
}
