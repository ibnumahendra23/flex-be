<?php

namespace App\Repositories\Dashboard\Company;

use App\Models\Company;
use Illuminate\Pagination\LengthAwarePaginator;

interface CompanyRepositoryInterface
{
    public function index($request): LengthAwarePaginator;
    public function show($id): Company;
    public function store(array $data): Company;
    public function update($id, array $data): Company;
    public function destroy($id): Company;
}
