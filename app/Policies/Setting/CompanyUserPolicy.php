<?php

namespace App\Policies\Setting;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class CompanyUserPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any company user.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('settings.user_overview.read');
    }

    /**
     * Determine whether the user can view the company user.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('settings.user_overview.read');
    }

    /**
     * Determine whether the user can create company user.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('settings.user_overview.create');
    }

    /**
     * Determine whether the user can update the company user.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('settings.user_overview.update');
    }

    /**
     * Determine whether the user can delete the company user.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermission('settings.user_overview.delete');
    }
}
