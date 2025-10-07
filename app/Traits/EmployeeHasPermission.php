<?php

namespace App\Traits;

use App\Enums\CompanyRoleEnum;
use App\Models\CompanyUser;
use Illuminate\Support\Facades\Auth;

trait EmployeeHasPermission
{
    public function hasPermission(string $permission)
    {
        $user = Auth::user() ?? $this;

        $companyUser = CompanyUser::where('user_id', $user->id)->first();
        if (!$companyUser || !$companyUser->company_user_role) {
            return false;
        }

        if (($companyUser->company_user_role->name === CompanyRoleEnum::Administrator->value) ||
            ($companyUser->company_user_role->name === CompanyRoleEnum::Owner->value)
        ) {
            return true;
        }

        $permissions = $companyUser->company_user_role->permissions->pluck('permission.name')->toArray();

        return in_array($permission, $permissions);
    }
}
