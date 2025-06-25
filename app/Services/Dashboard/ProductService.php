<?php

namespace App\Services\Dashboard;

use App\Models\Lead;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use App\Enums\LeadStatusEnum;
use App\Exceptions\TranslatableException;
use App\Models\CompanyProduct;
use App\Models\CompanyProductCategory;
use App\Repositories\Dashboard\Product\ProductRepositoryInterface;
use Faker\Factory as FakerFactory;

class ProductService
{
    public function __construct(
        protected ProductRepositoryInterface $productRepository,
    ) {}

    public function listCategoryProduct(Request $request): LengthAwarePaginator
    {
        return $this->productRepository->listCategoryProduct($request);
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

    public function destroyCategoryProduct(array $ids, bool $force = false): Collection
    {
        $products = $this->productRepository->getCategoryByIds($ids);
        foreach ($products as $product) {
            $this->productRepository->destroyCategoryProduct($product, $force);
        }

        return $products;
    }
    


    public function listProduct(Request $request): LengthAwarePaginator
    {
        return $this->productRepository->listProduct($request);
    }

    public function storeProduct(array $input): CompanyProduct
    {
        $user = Auth::user();
        $mainCompany = $user->mainCompany();
        $faker = FakerFactory::create('nl_NL');

        $data = [
            ...$input,
            'company_id' => $mainCompany->id,
            'color' => $faker->hexColor(),
        ];

        return $this->productRepository->storeProduct($data);
    }

    public function updateProduct(CompanyProduct $product, array $input): CompanyProduct
    {
        return $this->productRepository->updateProduct($product, $input);
    }


    public function destroyProduct(array $ids, bool $force = false): Collection
    {
        $products = $this->productRepository->getByIds($ids);
        foreach ($products as $product) {
            $this->productRepository->destroyProduct($product, $force);
        }

        return $products;
    }

    public function showProduct(CompanyProduct $product): CompanyProduct
    {
        if (!$product) {
            throw new TranslatableException(
                404,
                'api.ERROR.PRODUCT.NOT_FOUND',
                'api.ERROR.PRODUCT.NOT_FOUND'
            );
        }
        return $this->productRepository->showProduct($product);
    }

}