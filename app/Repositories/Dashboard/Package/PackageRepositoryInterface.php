<?php

namespace App\Repositories\Dashboard\Package;

use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Package;

interface PackageRepositoryInterface
{
    public function index($request): LengthAwarePaginator;
    public function show($id): Package;
}
