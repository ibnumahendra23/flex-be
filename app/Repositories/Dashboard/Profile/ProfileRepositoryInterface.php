<?php

namespace App\Repositories\Dashboard\Profile;

use App\Models\User;
use App\Models\Company;

interface ProfileRepositoryInterface
{
    public function update(User $data, array $input): User;
    public function destroy(User $data): User;
    public function requestEmail(User $data, array $input);
    public function verifyEmail(User $data, array $input);

    public function storeCompany(Company $data, array $input): Company;
    public function updateCompany(Company $data, array $input): Company;
    public function destroyCompany(Company $data): Company;
}
