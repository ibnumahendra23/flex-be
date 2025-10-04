<?php

namespace App\Policies\Setting;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class CompanyAccountPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any setting company account / profile.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('settings.account.read');
    }

    /**
     * Determine whether the user can view the setting company account / profile.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('settings.account.read');
    }

    /**
     * Determine whether the user can update the setting company account / profile.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('settings.account.update');
    }
}
