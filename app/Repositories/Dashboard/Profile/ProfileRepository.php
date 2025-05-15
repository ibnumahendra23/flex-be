<?php

namespace App\Repositories\Dashboard\Profile;

use App\Models\User;
use App\DTOs\Dashboard\Profile\ProfileDTO;
use App\DTOs\Dashboard\Profile\RequestEmailVerificationDTO;
use App\DTOs\Dashboard\Profile\VerifyEmailVerificationDTO;
use App\Models\CompanyPackageItem;
use App\Models\Company;

class ProfileRepository implements ProfileRepositoryInterface
{
    public function update(User $data, ProfileDTO $dto): User
    {
        $data->update($dto->toArray());
        return $data;
    }

    public function destroy(User $data): User
    {
        $data->delete();
        return $data;
    }

    public function requestEmail(User $data, RequestEmailVerificationDTO $dto)
    {
        $data->update($dto->toArray());
        return $data;
    }

    public function verifyEmail(User $data, VerifyEmailVerificationDTO $dto)
    {
        $data->update($dto->toArray());
        return $data;
    }

    public function storeCompany(Company $data, ProfileDTO $dto): Company
    {
        $data->create($dto->toArray());
        return $data;
    }

    public function updateCompany(Company $data, ProfileDTO $dto): Company
    {
        $data->update($dto->toArray());
        return $data;
    }

    public function destroyCompany(Company $data): Company
    {
        $data->delete();
        return $data;
    }
}
