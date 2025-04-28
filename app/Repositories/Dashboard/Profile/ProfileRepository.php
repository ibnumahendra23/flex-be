<?php

namespace App\Repositories\Dashboard\Profile;

use App\DTOs\Dashboard\ProfileDTO;
use App\Models\User;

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
}
