<?php

namespace App\Repositories\Dashboard\Product;

use App\Models\Company;
use App\Models\CompanyProductCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductRepository implements ProductRepositoryInterface
{
    public function index(Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $query = CompanyProductCategory::where('company_id', $mainCompany->id);

        return $query->paginate($perPage);
    }

    public function storeCategoryProduct(Company $company, array $input): CompanyProductCategory
    {
        $input['company_id'] = $company->id;
        return CompanyProductCategory::create($input);
    }

    public function updateCategoryProduct(CompanyProductCategory $category, array $input): CompanyProductCategory
    {
        $category->update($input);
        return $category;
    }
}
