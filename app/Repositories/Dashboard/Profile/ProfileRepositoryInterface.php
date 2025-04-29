<?php

namespace App\Repositories\Dashboard\Profile;

use App\Models\User;
use App\DTOs\Dashboard\Profile\RequestEmailVerificationDTO;
use App\DTOs\Dashboard\Profile\ProfileDTO;
use App\DTOs\Dashboard\Profile\VerifyEmailVerificationDTO;

interface ProfileRepositoryInterface
{
    public function update(User $user, ProfileDTO $dto): User;
    public function requestEmailVerification(User $user, RequestEmailVerificationDTO $dto);
    public function verifyEmailVerification(User $user, VerifyEmailVerificationDTO $dto);
    public function destroy(User $user): User;
}
