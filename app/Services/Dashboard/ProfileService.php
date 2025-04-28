<?php

namespace App\Services\Dashboard;

use App\DTOs\Dashboard\ProfileDTO;

use App\Models\User;
use App\Repositories\Dashboard\Profile\ProfileRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class ProfileService
{
    protected $repository;

    public function __construct(ProfileRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function show(): User
    {
        return Auth::user();
    }

    public function update(ProfileDTO $dto): User
    {
        $user = Auth::user();
        return $this->repository->update($user, $dto);
    }

    public function destroy(): User
    {
        $user = Auth::user();
        return $this->repository->destroy($user);
    }
}
