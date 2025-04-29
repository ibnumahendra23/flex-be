<?php

namespace App\Repositories\Dashboard\Profile;

use App\Models\User;
use App\DTOs\Dashboard\Profile\ProfileDTO;
use App\DTOs\Dashboard\Profile\RequestEmailVerificationDTO;
use App\DTOs\Dashboard\Profile\VerifyEmailVerificationDTO;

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

    public function requestEmailVerification(User $user, RequestEmailVerificationDTO $dto)
    {
        $user->update($dto->toArray());
        return $user;
    }

    public function verifyEmailVerification(User $user, VerifyEmailVerificationDTO $dto)
    {
        $user->update($dto->toArray());
        return $user;
    }
}
