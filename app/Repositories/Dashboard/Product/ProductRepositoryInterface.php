<?php

namespace App\Repositories\Dashboard\Product;

use App\Models\Company;
use App\Models\CompanyProduct;
use App\Models\CompanyProductCategory;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

interface ProductRepositoryInterface
{
    public function listCategoryProduct(Request $request): LengthAwarePaginator;
    public function storeCategoryProduct(Company $company,array $input): CompanyProductCategory;
    public function updateCategoryProduct(CompanyProductCategory $category, array $input): CompanyProductCategory;
    public function destroyCategoryProduct(CompanyProductCategory $category,  bool $force = false): CompanyProductCategory;
    public function getCategoryByIds(array $ids): Collection;

    public function listProduct(Request $request): LengthAwarePaginator;
    public function storeProduct(array $input): CompanyProduct;
    public function updateProduct(CompanyProduct $product, array $input): CompanyProduct;
    public function getByIds(array $ids): Collection;
    public function destroyProduct(CompanyProduct $product,  bool $force = false): CompanyProduct;
    public function showProduct(CompanyProduct $product): CompanyProduct;
}
