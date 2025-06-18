<?php

namespace App\Repositories\Dashboard\Setting;

use App\Enums\CompanyInvitationEnum;
use App\Enums\CompanyStatusEnum;
use App\Models\User;
use App\Models\Company;
use App\Models\CompanyAgenda;
use App\Models\CompanyTeam;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use App\Models\CompanyInvitation;
use App\Models\CompanyTeamUser;
use App\Models\CompanyUser;
use App\Models\CompanyUserRole;
use App\Models\WorkDay;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

    public function inviteEmployee(Company $company, array $input): CompanyInvitation
    {
        return $company->company_invitations()->create($input);
    }

    public function assignDefaultRoleToCompanyUser(Company $company): Company
    {
        $defaultCompany = [
            [
                'id' => (string) Str::uuid(),
                'name' => 'Verkoop',
                'description' => 'Verkoopteam met beperkte rechten',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Uitvoering', 
                'description' => 'Uitvoeringsteam met beperkte rechten',
                'created_at' => now(),
                'updated_at' => now(),
            ]
            ];
        $company->company_user_roles()->createMany($defaultCompany);
        
        return $company;
    }

    public function acceptEmployeeInvitation(CompanyInvitation $userInvited): CompanyInvitation
    {
        $userInvited->status = CompanyInvitationEnum::ACCEPTED->value;
        $userInvited->accepted_at = now();
        $userInvited->save();

        return $userInvited;
    }

    public function cancelEmployeeInvitation(CompanyInvitation $userInvited): CompanyInvitation
    {
        $userInvited->status = CompanyInvitationEnum::CANCELLED->value;
        $userInvited->save();

        $user = User::where('email', $userInvited->email)->first();
        if ($user) {
            CompanyUser::where('user_id', $user->id)->update(['status' => CompanyStatusEnum::CANCELLED->value]);
        }


        return $userInvited;
    }

    public function resendEmployeeInvitation(CompanyInvitation $userInvited): CompanyInvitation
    {
        $userInvited->status = CompanyInvitationEnum::RESENDED->value;
        $userInvited->token = Str::random(40);
        $userInvited->save();

        return $userInvited;
    }

    public function listEmployeeInvitation(Request $request, Company $company): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $query =  $company->company_invitations()
        ->where('status',CompanyInvitationEnum::ACCEPTED->value)
        ->orWhere('status',CompanyInvitationEnum::INVITED->value)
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

    public function listCompanyAgenda(Request $request, Company $company): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = $company->company_agendas();

        return $query->paginate($perPage);
    }

    public function storeCompanyAgenda(Company $company, array $input): Collection
    {
        DB::transaction(function () use ($company, $input) {
            $companyAgendaIds = collect($input)
                ->filter(fn($value) => !empty($value['id']))
                ->pluck('id')
                ->toArray();

            $company->company_agendas()->whereNotIn('id', $companyAgendaIds)->delete();

            foreach ($input as $value) {
                if (!empty($value['id'])) {
                    $companyAgenda = $company->company_agendas()->find($value['id']);
                    
                    // Update existing agenda
                    $companyAgenda->title = $value['title'];
                    $companyAgenda->start_time = $value['start_time'];
                    $companyAgenda->end_time = $value['end_time'];
                    $companyAgenda->sales_appointment = $value['sales_appointment'];
                    $companyAgenda->executor_appointment = $value['executor_appointment'];
                    $companyAgenda->save();
                } else {
                    $company->company_agendas()->create([
                        'company_id' => $company->id,
                        'title' => $value['title'],
                        'start_time' => $value['start_time'],
                        'end_time' => $value['end_time'],
                        'sales_appointment' => $value['sales_appointment'],
                        'executor_appointment' => $value['executor_appointment'],
                    ]);
                }
            }
        });

        return $company->company_agendas()->get();
    }

    public function createDefaultAgenda(Company $company): Collection
    {
        $defaultAgendas = [
            [
                'id' => (string) Str::uuid(),
                'title' => 'Ochtend',
                'start_time' => "09:00:00",
                'end_time' => "12:00:00",
                'sales_appointment' => 3,
                'executor_appointment' => 2,
            ],
            [
                'id' => (string) Str::uuid(),
                'title' => 'Middag',
                'start_time' => "13:00:00",
                'end_time' => "17:00:00",
                'sales_appointment' => 3,
                'executor_appointment' => 2,
            ],
            [
                'id' => (string) Str::uuid(),
                'title' => 'Avond',
                'start_time' => "18:00:00",
                'end_time' => "21:00:00",
                'sales_appointment' => 3,
                'executor_appointment' => 2,
            ],
        ];

        return $company->company_agendas()->createMany($defaultAgendas);
    }
}
