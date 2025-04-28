<?php

namespace App\Repositories\Dashboard\Profile;

use App\DTOs\Dashboard\ProfileDTO;
use App\Models\User;

interface ProfileRepositoryInterface
{
    public function update(User $user, ProfileDTO $dto): User;
    public function destroy(User $user): User;
}
