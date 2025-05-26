<?php

namespace App\Repositories\Auth;

use App\Models\User;

interface AuthRepositoryInterface
{
    public function store(array $data): User;
    public function findOrFail(string $id): User;
}
