<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class QuotePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any quotes.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('sale.quotation.read');
    }

    /**
     * Determine whether the user can view the quotes.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('sale.quotation.read');
    }

    /**
     * Determine whether the user can create quotes.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('sale.quotation.create');
    }

    /**
     * Determine whether the user can update the quotes.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('sale.quotation.update');
    }

    /**
     * Determine whether the user can delete the quotes.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermission('sale.quotation.delete');
    }
}
