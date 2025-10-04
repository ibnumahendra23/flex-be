<?php

namespace App\Policies\Setting;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class CompanyPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any setting company.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('settings.company.read');
    }

    /**
     * Determine whether the user can view the setting company.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('settings.company.read');
    }

    /**
     * Determine whether the user can update the setting company.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('settings.company.update');
    }
}
