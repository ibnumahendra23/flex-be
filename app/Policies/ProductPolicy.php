<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProductPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any products.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('sale.products.read');
    }

    /**
     * Determine whether the user can view the products.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('sale.products.read');
    }

    /**
     * Determine whether the user can create products.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('sale.products.create');
    }

    /**
     * Determine whether the user can update the products.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('sale.products.update');
    }

    /**
     * Determine whether the user can delete the products.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermission('sale.products.delete');
    }
}
