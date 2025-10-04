<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class InvoicePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any invoices.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('sale.invoice.read');
    }

    /**
     * Determine whether the user can view the invoices.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('sale.invoice.read');
    }

    /**
     * Determine whether the user can create invoices.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('sale.invoice.create');
    }

    /**
     * Determine whether the user can update the invoices.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('sale.invoice.update');
    }

    /**
     * Determine whether the user can delete the invoices.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermission('sale.invoice.delete');
    }
}
