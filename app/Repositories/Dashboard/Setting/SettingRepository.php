<?php

namespace App\Repositories\Dashboard\Setting;

use App\Enums\CompanyInvitationStatusEnum;
use App\Enums\CompanyStatusEnum;
use App\Models\User;
use App\Models\Company;
use App\Models\CompanyTeam;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use App\Models\CompanyInvitation;
use App\Models\CompanyTeamUser;
use App\Models\CompanyUser;
use App\Models\CompanyUserRole;
use App\Models\WorkDay;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Helpers\CompanyRoleHelper;
use App\Enums\CompanyUserStatusEnum;
use App\Enums\RoleEnum;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;


class SettingRepository implements SettingRepositoryInterface
{
    public function storeCompany(User $data, array $input): Company
    {
        $addressData = $input['address'] ?? null;
        unset($input['address']);

        $company = Company::create($input);

        DB::table('company_users')->insert([
            'id' => (string) Str::uuid(),
            'company_id' => $company->id,
            'user_id' => $data->id,
            'is_main' => true,
            'is_owner' => true,
            'status' => CompanyStatusEnum::ACTIVE->value,
            'joined_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($addressData) {
            $company->company_addresses()->create($addressData);
        }

        return $company->fresh(['company_addresses']);
    }

    public function updateCompany(Company $data, array $input): Company
    {
        $data->update($input);

        if (!empty($input['address'])) {
            $data->company_addresses()->updateOrCreate([], $input['address']);
        }

        return $data->fresh(['company_addresses']);
    }

    public function destroyCompany(Company $data): Company
    {
        $data->delete();
        return $data;
    }

    // ----------------- Team ----------------- \\
    public function indexTeam(Request $request, User $data): LengthAwarePaginator
    {
        return $data->companies()->first()->company_teams()
            ->when($request->input('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->input('search') . '%');
            })
            ->when($request->input('type'), function ($query) use ($request) {
                $query->where('type', $request->input('type'));
            })
            ->latest()
            ->paginate($request->input('per_page', 10));
    }

    public function showTeam(CompanyTeam $data): CompanyTeam
    {
        return $data->load(['company_team_users.company_user']);
    }

    public function storeTeam(Company $data, array $input): CompanyTeam
    {
        $team = $data->company_teams()->create($input);

        return $team;
    }

    public function updateTeam(CompanyTeam $data, array $input): CompanyTeam
    {
        $data->update($input);

        return $data;
    }

    public function destroyTeam(CompanyTeam $data): CompanyTeam
    {
        $data->delete();
        return $data;
    }

    public function inviteEmployee(Company $company, User $invitedBy, array $input, array $validWorkDays): CompanyInvitation
    {
        return DB::transaction(function () use ($company, $invitedBy, $input, $validWorkDays) {

            $invitation = $company->company_invitations()->create([
                'invited_by' => $invitedBy->id,
                'name' => $input['name'],
                'email' => $input['email'],
                'phone' => $input['phone'],
                'status' => CompanyInvitationStatusEnum::INVITED->value,
                'token' => Str::random(40),
                'role' => $input['company_user_role_id'],
            ]);

            $user = User::firstOrCreate(
                ['email' => $input['email']],
                [
                    'id' => (string) Str::uuid(),
                    'name' => $input['name'],
                    'phone' => $input['phone'],
                    'password' => Hash::make(Str::random(16)),
                    'language' => 'nl',
                    'global_role_id' => Role::where('name', RoleEnum::Employee->value)->first()->id,
                ]
            );

            $companyUser = $company->company_users()->create([
                'id' => (string) Str::uuid(),
                'user_id' => $user->id,
                'is_main' => false,
                'is_owner' => false,
                'status' => CompanyUserStatusEnum::PENDING->value,
                'start_time' => $input['start_time'],
                'end_time' => $input['end_time'],
                'joined_at' => now(),
            ]);

            foreach ($validWorkDays as $workDayId) {
                $companyUser->work_days()->create([
                    'id' => (string) Str::uuid(),
                    'company_user_id' => $companyUser->id,
                    'work_day_id' => $workDayId,
                ]);
            }

            return $invitation;
        });
    }

    public function resendEmployeeInvitation(CompanyInvitation $invitation): CompanyInvitation
    {
        $invitation->update([
            'status' => CompanyInvitationStatusEnum::RESENT->value,
            'token' => Str::random(40),
        ]);

        return $invitation;
    }


    public function cancelEmployeeInvitation(CompanyInvitation $invitation): CompanyInvitation
    {
        DB::transaction(function () use ($invitation) {
            $invitation->update([
                'status' => CompanyInvitationStatusEnum::CANCELLED->value
            ]);

            $user = User::where('email', $invitation->email)->first();

            if ($user) {
                $companyUser = CompanyUser::where('user_id', $user->id)
                    ->where('company_id', $invitation->company_id)
                    ->first();

                if ($companyUser) {
                    $companyUser->work_days()->delete();
                    $companyUser->delete();
                }

                if (CompanyUser::where('user_id', $user->id)->count() === 0) {
                    $user->delete();
                }
            }
        });

        return $invitation;
    }


    public function assignDefaultRoleToCompanyUser(Company $company): Company
    {
        $company->company_user_roles()->createMany(
            CompanyRoleHelper::defaultRoles()
        );
        return $company;
    }

    // public function acceptEmployeeInvitation(CompanyInvitation $userInvited): CompanyInvitation
    // {
    //     $userInvited->status = CompanyInvitationStatusEnum::ACCEPTED->value;
    //     $userInvited->accepted_at = now();
    //     $userInvited->save();

    //     return $userInvited;
    // }

    public function listEmployeeInvitation(Request $request, Company $company): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $query =  $company->company_invitations()
        ->with(['roles'])
        ->when($request->input('search'), function ($query) use ($request, $search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->filter($filters);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function listWorkDayEmployee(Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        return WorkDay::paginate($perPage);
    }

    public function listRoleEmployee(Request $request, Company $company): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);
        $search  = $request->input('search');

        $query = $company->company_user_roles()
        ->search($search);

        return $query->paginate($perPage);
    }

    public function addTeamEmployee(array $input): CompanyTeamUser
    {
        $data = [
            'id' => (string) Str::uuid(),
            'company_team_id' => $input['company_team_id'],
            'company_user_id' => $input['company_user_id'],
            'created_at' => now(),
            'updated_at' => now(),
        ];
        return CompanyTeamUser::create($data);
    }

    public function updateEmployeeUser(array $input): User
    {
        $user = User::findOrFail($input['user_id']);
        $user->name = $input['name'];
        $user->save();

        return $user;
    }

    public function deleteEmployeeUser(User $user): User
    {
        $user->delete();

        return $user;
    }
}
