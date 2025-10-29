<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SupportPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any supports.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('help.support.read');
    }

    /**
     * Determine whether the user can view the supports.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('help.support.read');
    }

    /**
     * Determine whether the user can create supports.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('help.support.create');
    }

    /**
     * Determine whether the user can update the supports.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('help.support.update');
    }

    /**
     * Determine whether the user can delete the supports.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermission('help.support.delete');
    }
}
