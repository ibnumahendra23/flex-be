<?php

namespace App\Policies\Setting;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class CompanyUserRolePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any company user role.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('settings.role.read');
    }

    /**
     * Determine whether the user can view the company user role.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('settings.role.read');
    }

    /**
     * Determine whether the user can create company user role.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('settings.role.create');
    }

    /**
     * Determine whether the user can update the company user role.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('settings.role.update');
    }

    /**
     * Determine whether the user can delete the company user role.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermission('settings.role.delete');
    }
}
