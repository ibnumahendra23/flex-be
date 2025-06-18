<?php

namespace App\Repositories\Auth;

use App\Enums\CompanyUserStatusEnum;
use App\Enums\CompanyInvitationStatusEnum;
use App\Models\CompanyInvitation;
use App\Models\User;
use App\Models\CompanyUser;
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

    public function registerEmployee(CompanyInvitation $invitation, array $data): User
    {
        return DB::transaction(function () use ($invitation, $data) {

            $invitation->update([
                'status' => CompanyInvitationStatusEnum::ACCEPTED->value,
                'accepted_at' => now(),
            ]);

            $user = User::where('email', $invitation->email)->firstOrFail();
            $user->update($data);

            CompanyUser::where('company_id', $invitation->company_id)
                ->where('user_id', $user->id)
                ->update([
                    'status' => CompanyUserStatusEnum::ACTIVE->value,
                    'joined_at' => now(),
                ]);

            return $user;
        });
    }
}
