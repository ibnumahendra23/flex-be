<?php

namespace App\Repositories\Dashboard\Setting;

use App\Models\User;
use App\Models\Company;
use App\Models\CompanyTeam;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;


class SettingRepository implements SettingRepositoryInterface
{
    public function storeCompany(User $data, array $input): Company
    {
        $addressData = $input['address'] ?? null;
        unset($input['address']);

        $company = Company::create($input);

        $company->users()->attach($data->id, ['is_main' => true]);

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

    public function inviteUser(Company $company, array $input)
    {
        return $company->company_invitations()->create([
            'invited_by' => auth()->id(),
            'team_id' => $input['team_id'] ?? null,
            'email' => $input['email'],
            'role' => $input['role'] ?? null,
        ]);
    }
}
