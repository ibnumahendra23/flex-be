<?php

namespace App\Repositories\Auth;

use App\Models\User;

class AuthRepository implements AuthRepositoryInterface
{
    public function store(array $data): User
    {
        return User::create($data);
    }

    public function findOrFail(string $id): User
    {
        return User::findOrFail($id);
    }
}
