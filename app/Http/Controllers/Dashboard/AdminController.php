<?php

namespace App\Http\Controllers\Dashboard;

use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\Dashboard\Admin\MemberResource;
use App\Http\Resources\Dashboard\Admin\PackageResource;
use App\Http\Resources\Dashboard\Admin\SubscriptionResource;
use App\Services\Dashboard\AdminService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    protected $service;
    protected string $moduleName = 'admin';

    public function __construct(AdminService $adminService)
    {
        $this->service = $adminService;
    }

    // ================================== Member ==================================\\
    public function listMembers(Request $request): JsonResponse
    {
        $res = $this->service->listMembers($request);

        return ResponseHelper::success(
            paginate_with_resource(MemberResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }


    // ================================== Subscription ==================================\\
    public function listSubscriptions(Request $request): JsonResponse
    {
        $res = $this->service->listSubscriptions($request);

        return ResponseHelper::success(
            paginate_with_resource(SubscriptionResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    // ================================== Package ==================================\\
    public function listPackage(Request $request): JsonResponse
    {
        $res = $this->service->listPackage($request);

        return ResponseHelper::success(
            paginate_with_resource(PackageResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

}
