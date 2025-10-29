<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class AgreementPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any agreements.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('sale.workagreement.read');
    }

    /**
     * Determine whether the user can view the agreements.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('sale.workagreement.read');
    }

    /**
     * Determine whether the user can create agreements.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('sale.workagreement.create');
    }

    /**
     * Determine whether the user can update the agreements.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('sale.workagreement.update');
    }

    /**
     * Determine whether the user can delete the agreements.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermission('sale.workagreement.delete');
    }
}
