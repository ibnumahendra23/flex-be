<?php

namespace App\Repositories\Dashboard\Product;

use App\Models\Company;
use App\Models\CompanyProductCategory;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface ProductRepositoryInterface
{
    public function index(Request $request): LengthAwarePaginator;
    public function storeCategoryProduct(Company $company,array $input): CompanyProductCategory;
    public function updateCategoryProduct(CompanyProductCategory $category, array $input): CompanyProductCategory;
}
