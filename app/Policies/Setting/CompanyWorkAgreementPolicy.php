<?php

namespace App\Policies\Setting;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class CompanyWorkAgreementPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any setting company work agreement.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('sale.workagreement.read');
    }

    /**
     * Determine whether the user can view the setting company work agreement.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('sale.workagreement.read');
    }

    /**
     * Determine whether the user can update the setting company work agreement.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('sale.workagreement.update');
    }
}
