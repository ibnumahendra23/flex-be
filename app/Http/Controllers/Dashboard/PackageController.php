<?php

namespace App\Http\Controllers\Dashboard;

use App\Services\Dashboard\PackageService;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\Dashboard\PackageResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    protected $service;
    protected string $moduleName = 'package';

    public function __construct(PackageService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request): JsonResponse
    {
        $res = $this->service->index($request);

        return ResponseHelper::success(
            paginate_with_resource(PackageResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    public function show($id): JsonResponse
    {
        $res = $this->service->show($id);

        return ResponseHelper::success(
            new PackageResource($res),
            ModuleLangHelper::get($this->moduleName, 'show')
        );
    }
}
