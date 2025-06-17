<?php

namespace App\Repositories\Auth;

use App\Enums\CompanyInvitationEnum;
use App\Models\CompanyInvitation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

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

    public function registerEmployee(CompanyInvitation $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            // Update status on company_invitation to accepted
            $user->update([
                'status' => CompanyInvitationEnum::ACCEPTED->value,
                'accepted_at' => now(),
            ]);

            // Update user data
            $userModel = User::where('email', $user->email)->firstOrFail();
            $userModel->update([
                'password' => $data['password'],
                'language' => $data['language'],
            ]);

            return $userModel;
        });
    }
}
