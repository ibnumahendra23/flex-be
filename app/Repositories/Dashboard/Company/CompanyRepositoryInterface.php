<?php

namespace App\Repositories\Dashboard\Company;

use App\DTOs\Dashboard\CompanyDTO;
use App\Models\Company;
use Illuminate\Pagination\LengthAwarePaginator;

interface CompanyRepositoryInterface
{
    public function index($request): LengthAwarePaginator;
    public function show($id): Company;
    public function store(CompanyDTO $dto): Company;
    public function update($id, CompanyDTO $dto): Company;
    public function destroy($id): Company;
}
