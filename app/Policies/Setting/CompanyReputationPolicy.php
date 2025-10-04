<?php

namespace App\Policies\Setting;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class CompanyReputationPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any setting company reputation.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('settings.reputation_management.read');
    }

    /**
     * Determine whether the user can view the setting company reputation.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('settings.reputation_management.read');
    }

    /**
     * Determine whether the user can update the setting company reputation.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('settings.reputation_management.update');
    }
}
