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
            $company->address()->create($addressData);
        }

        return $company->fresh(['address']);
    }

    public function updateCompany(Company $data, array $input): Company
    {
        $data->update($input);

        if (!empty($input['address'])) {
            $data->address()->updateOrCreate([], $input['address']);
        }

        return $data->fresh(['address']);
    }

    public function destroyCompany(Company $data): Company
    {
        $data->delete();
        return $data;
    }

    // ----------------- Team ----------------- \\
    public function indexTeam(Request $request, User $data): LengthAwarePaginator
    {
        return $data->getCompany()->teams()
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
        return $data->load(['company_user','company_team_user']);
    }

    public function storeTeam(Company $data, array $input): CompanyTeam
    {
        return $data->teams()->create($input);
    }

    public function updateTeam(CompanyTeam $data, array $input): CompanyTeam
    {
        return $data->update($input);
    }

    public function destroyTeam(CompanyTeam $data): CompanyTeam
    {
        $data->delete();
        return $data;
    }
}
