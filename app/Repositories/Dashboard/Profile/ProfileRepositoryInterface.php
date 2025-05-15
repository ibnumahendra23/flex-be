<?php

namespace App\Repositories\Dashboard\Profile;

use App\Models\User;
use App\DTOs\Dashboard\Profile\ProfileDTO;
use App\DTOs\Dashboard\Profile\RequestEmailVerificationDTO;
use App\DTOs\Dashboard\Profile\VerifyEmailVerificationDTO;
use App\Models\Company;

interface ProfileRepositoryInterface
{
    public function update(User $data, ProfileDTO $dto): User;
    public function destroy(User $data): User;
    public function requestEmail(User $data, RequestEmailVerificationDTO $dto);
    public function verifyEmail(User $data, VerifyEmailVerificationDTO $dto);

    public function storeCompany(Company $data, ProfileDTO $dto): Company;
    public function updateCompany(Company $data, ProfileDTO $dto): Company;
    public function destroyCompany(Company $data): Company;
}
