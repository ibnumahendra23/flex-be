<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class LeadPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any leads.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('leads.read');
    }

    /**
     * Determine whether the user can view the leads.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('leads.read');
    }

    /**
     * Determine whether the user can create leads.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('leads.create');
    }

    /**
     * Determine whether the user can update the leads.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('leads.update');
    }

    /**
     * Determine whether the user can delete the leads.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermission('leads.delete');
    }
}
