<?php

namespace App\Repositories\Dashboard\Profile;

use App\Models\User;
use App\DTOs\Dashboard\Profile\ProfileDTO;
use App\DTOs\Dashboard\Profile\RequestEmailVerificationDTO;
use App\DTOs\Dashboard\Profile\VerifyEmailVerificationDTO;
use App\Models\UserPackageItem;

interface ProfileRepositoryInterface
{
    public function update(User $user, ProfileDTO $dto): User;
    public function destroy(User $user): User;
    public function requestEmail(User $user, RequestEmailVerificationDTO $dto);
    public function verifyEmail(User $user, VerifyEmailVerificationDTO $dto);
}
