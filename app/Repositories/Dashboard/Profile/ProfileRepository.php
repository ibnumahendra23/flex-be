<?php

namespace App\Repositories\Dashboard\Profile;

use App\Models\User;
use App\Models\CompanyPackageItem;
use App\Models\Company;

class ProfileRepository implements ProfileRepositoryInterface
{
    public function update(User $data, array $input): User
    {
        $data->update($input);
        return $data;
    }

    public function destroy(User $data): User
    {
        $data->delete();
        return $data;
    }

    public function requestEmail(User $data, array $input)
    {
        $data->update($input);
        return $data;
    }

    public function verifyEmail(User $data, array $input)
    {
        $data->update($input);
        return $data;
    }

    public function storeCompany(Company $data, array $input): Company
    {
        return $data->create($input);
    }

    public function updateCompany(Company $data, array $input): Company
    {
        $data->update($input);

        if (!empty($input['address'])) {
            $data->address()->updateOrCreate([], $input['address']);
        }

        return $data->fresh(['address']);
    }

    public function destroyCompany(Company $data): Company
    {
        $data->delete();
        return $data;
    }
}
