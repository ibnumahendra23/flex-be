<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class CostPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any expands.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('sale.expand.read');
    }

    /**
     * Determine whether the user can view the expands.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('sale.expand.read');
    }

    /**
     * Determine whether the user can create expands.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('sale.expand.create');
    }

    /**
     * Determine whether the user can update the expands.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('sale.expand.update');
    }

    /**
     * Determine whether the user can delete the expands.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermission('sale.expand.delete');
    }
}
