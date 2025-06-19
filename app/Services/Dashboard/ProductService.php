<?php

namespace App\Services\Dashboard;

use App\Models\Lead;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use App\Enums\LeadStatusEnum;
use App\Exceptions\TranslatableException;
use App\Models\CompanyProductCategory;
use App\Repositories\Dashboard\Product\ProductRepositoryInterface;
use Illuminate\Support\Str;

class ProductService
{
    public function __construct(
        protected ProductRepositoryInterface $productRepository,
    ) {}

    public function index(Request $request): LengthAwarePaginator
    {
        return $this->productRepository->index($request);
    }

    public function storeCategoryProduct(array $input): CompanyProductCategory
    {
        $user = Auth::user();
        $mainCompany = $user->mainCompany();

        $existCategory = CompanyProductCategory::where('company_id', $mainCompany->id)
            ->where('name', $input['name'])
            ->first();

        if ($existCategory) {
            throw new TranslatableException(
                422,
                'api.ERROR.PRODUCT.CATEGORY_ALREADY_EXISTS',
                'api.ERROR.PRODUCT.CATEGORY_ALREADY_EXISTS'
            );
        }

        return $this->productRepository->storeCategoryProduct($mainCompany, $input);
    }

    public function updateCategoryProduct(CompanyProductCategory $category, array $input): CompanyProductCategory
    {
        return $this->productRepository->updateCategoryProduct($category, $input);
    }
    
}