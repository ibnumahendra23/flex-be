<?php

namespace App\Repositories\Dashboard\Product;

use App\Models\Company;
use App\Models\CompanyProduct;
use App\Models\CompanyProductCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ProductRepository implements ProductRepositoryInterface
{
    public function listCategoryProduct(Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);
        $search = $request->input('search');

        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $query = CompanyProductCategory::where('company_id', $mainCompany->id);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $query->withCount('products');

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

    public function getCategoryByIds(array $ids): Collection
    {
        return CompanyProductCategory::withTrashed()
        ->whereIn('id', $ids)
        ->get();
    }
    

    public function destroyCategoryProduct(CompanyProductCategory $category,  bool $force = false): CompanyProductCategory
    {
        if ($force && $category->trashed()) {
            $category->forceDelete();
        } else {
            $category->delete();
        }

        return $category;
    }

    public function listProduct(Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $query = CompanyProduct::where('company_id', $mainCompany->id)
            ->with(['category'])
            ->search($search);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function storeProduct(array $input): CompanyProduct
    {
        return CompanyProduct::create($input);
    }

    public function updateProduct(CompanyProduct $product, array $input): CompanyProduct
    {
        $product->update($input);
        return $product;
    }

    public function getByIds(array $ids): Collection
    {
        return CompanyProduct::withTrashed()
        ->whereIn('id', $ids)
        ->get();
    }

    public function destroyProduct(CompanyProduct $product,  bool $force = false): CompanyProduct
    {
        if ($force && $product->trashed()) {
            $product->forceDelete();
        } else {
            $product->delete();
        }

        return $product;
    }

    public function showProduct(CompanyProduct $product): CompanyProduct
    {
        return $product->load(['category']);
    }
}
