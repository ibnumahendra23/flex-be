<?php

namespace App\Http\Controllers\Dashboard;

use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Product\StoreProductRequest;
use App\Models\CompanyProductCategory;
use App\Services\Dashboard\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    protected $service;
    protected string $moduleName = 'product';

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }
    /**
     * List product categories
     */
    public function listCategoryProduct(Request $request)
    {
        // $this->authorize('viewAny', CompanyProductCategory::class);
        $res = $this->service->index($request);
        return ResponseHelper::success($res,
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    public function storeCategoryProduct(StoreProductRequest $request): JsonResponse
    {
        $res = $this->service->storeCategoryProduct($request->validated());
        return ResponseHelper::success($res,
            ModuleLangHelper::get($this->moduleName, 'store')
        );
    }

    public function updateCategoryProduct(StoreProductRequest $request, CompanyProductCategory $data): JsonResponse
    {
        $res = $this->service->updateCategoryProduct($data, $request->validated());
        return ResponseHelper::success($res,
            ModuleLangHelper::get($this->moduleName, 'update')
        );
    }
}
