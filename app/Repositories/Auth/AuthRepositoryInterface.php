<?php

namespace App\Repositories\Auth;

use App\Models\CompanyInvitation;
use App\Models\User;

interface AuthRepositoryInterface
{
    public function store(array $data): User;
    public function findOrFail(string $id): User;
    public function registerEmployee(CompanyInvitation $user,array $data): User;
}
