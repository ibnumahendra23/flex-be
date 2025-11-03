<?php

namespace App\Repositories\Auth;

use App\Enums\CompanyUserStatusEnum;
use App\Enums\CompanyInvitationStatusEnum;
use App\Models\CompanyInvitation;
use App\Models\User;
use App\Models\CompanyUser;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Enums\RoleEnum;
use App\Models\Role;

class AuthRepository implements AuthRepositoryInterface
{
    public function store(array $data): User
    {
        $user = User::create($data);

        $invitation = CompanyInvitation::where('email', $data['email'])
            ->where('status', CompanyInvitationStatusEnum::INVITED->value)
            ->first();

        if ($invitation) {
            $invitation->update([
                'status' => CompanyInvitationStatusEnum::INVALID->value,
            ]);
        }

        return $user;
    }

    public function findOrFail(string $id): User
    {
        return User::findOrFail($id);
    }

    public function storeEmployee(CompanyInvitation $invitation, array $data): User
    {
        return DB::transaction(function () use ($invitation, $data) {
            // Update invitation
            $invitation->update([
                'status' => CompanyInvitationStatusEnum::ACCEPTED->value,
                'accepted_at' => now(),
            ]);

            // Insert user
            $user = User::create([
                'id' => (string) Str::uuid(),
                'name' => $invitation->name,
                'email' => $invitation->email,
                'phone' => $invitation->phone,
                'password' => Hash::make($data['password']),
                'language' => $data['language'],
                'global_role_id' => Role::where('name', RoleEnum::Employee->value)->first()->id,
                'email_verified_at' => now(),
            ]);

            // Insert CompanyUser
            $companyUser = CompanyUser::create([
                'id' => (string) Str::uuid(),
                'company_id' => $invitation->company_id,
                'user_id' => $user->id,
                'company_user_role_id' => $invitation->company_user_role_id,
                'is_owner' => false,
                'is_main' => true,
                'status' => CompanyUserStatusEnum::ACTIVE->value,
                'start_time' => $invitation->start_time,
                'end_time' => $invitation->end_time,
                'joined_at' => now(),
                'day_rate' => $invitation->day_rate,
            ]);

            // Insert WorkDays
            foreach (json_decode($invitation->work_days, true) as $workDayId) {
                DB::table('company_user_work_days')->insert([
                    'id' => (string) Str::uuid(),
                    'company_user_id' => $companyUser->id,
                    'work_day_id' => $workDayId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return $user;
        });
    }
}
