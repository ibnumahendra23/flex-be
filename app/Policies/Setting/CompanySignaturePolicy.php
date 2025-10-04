<?php

namespace App\Policies\Setting;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class CompanySignaturePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any setting company signature.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('settings.signature.read');
    }

    /**
     * Determine whether the user can view the setting company signature.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('settings.signature.read');
    }

    /**
     * Determine whether the user can update the setting company signature.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('settings.signature.update');
    }
}
