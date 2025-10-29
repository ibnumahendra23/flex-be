<?php

namespace App\Policies\Setting;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class TeamPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any teams.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('settings.team.read');
    }

    /**
     * Determine whether the user can view the teams.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('settings.team.read');
    }

    /**
     * Determine whether the user can create teams.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('settings.team.create');
    }

    /**
     * Determine whether the user can update the teams.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('settings.team.update');
    }

    /**
     * Determine whether the user can delete the teams.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermission('settings.team.delete');
    }
}
