<?php

namespace App\Repositories\Dashboard\Profile;

use App\Models\User;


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
}
