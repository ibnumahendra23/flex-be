<?php

namespace App\Repositories\Dashboard\Profile;

use App\Models\User;
use App\Models\Company;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\CompanyTeam;
use Illuminate\Http\Request;

interface ProfileRepositoryInterface
{
    public function update(User $data, array $input): User;
    public function destroy(User $data): User;
}
