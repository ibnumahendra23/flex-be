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
    public function update(User $user, ProfileDTO $dto): User
    {
        $user->update($dto->toArray());
        return $user;
    }

    public function destroy(User $user): User
    {
        $user->delete();
        return $user;
    }

    public function requestEmail(User $user, RequestEmailVerificationDTO $dto)
    {
        $user->update($dto->toArray());
        return $user;
    }

    public function verifyEmail(User $user, VerifyEmailVerificationDTO $dto)
    {
        $user->update($dto->toArray());
        return $user;
    }

    public function createCompany(Company $company, ProfileDTO $dto): Company
    {
        $company->create($dto->toArray());
        return $company;
    }

    public function updateCompany(Company $company, ProfileDTO $dto): Company
    {
        $company->update($dto->toArray());
        return $company;
    }
}
