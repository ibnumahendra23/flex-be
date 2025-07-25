<?php

namespace App\Http\Controllers\Dashboard;

use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\Dashboard\MemberResource;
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

}
