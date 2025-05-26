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
}
