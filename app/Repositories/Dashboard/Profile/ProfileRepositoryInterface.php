<?php

namespace App\Repositories\Dashboard\Profile;

use App\Models\User;
use App\Models\Company;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\CompanyTeam;
use Illuminate\Http\Request;

interface ProfileRepositoryInterface
{
    public function update(User $data, array $input): User;
    public function destroy(User $data): User;
    public function requestEmail(User $data, array $input);
    public function verifyEmail(User $data, array $input);

    public function storeCompany(Company $data, array $input): Company;
    public function updateCompany(Company $data, array $input): Company;
    public function destroyCompany(Company $data): Company;

    // public function indexTeam(Request $request, User $user): LengthAwarePaginator;
    public function showTeam(CompanyTeam $data): CompanyTeam;
    public function storeTeam(Company $data, array $input): CompanyTeam;
    public function updateTeam(CompanyTeam $data, array $input): CompanyTeam;
    public function destroyTeam(CompanyTeam $data): CompanyTeam;
}
