<?php

namespace App\Repositories\Dashboard\Profile;

use App\Models\User;
use App\DTOs\Dashboard\Profile\ProfileDTO;
use App\DTOs\Dashboard\Profile\RequestEmailVerificationDTO;
use App\DTOs\Dashboard\Profile\VerifyEmailVerificationDTO;
use App\Models\Company;

interface ProfileRepositoryInterface
{
    public function update(User $user, ProfileDTO $dto): User;
    public function destroy(User $user): User;
    public function requestEmail(User $user, RequestEmailVerificationDTO $dto);
    public function verifyEmail(User $user, VerifyEmailVerificationDTO $dto);

    public function storeCompany(Company $company, ProfileDTO $dto): Company;
    public function updateCompany(Company $company, ProfileDTO $dto): Company;
    public function destroyCompany(Company $company): Company;
}
