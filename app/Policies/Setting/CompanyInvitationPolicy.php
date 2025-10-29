<?php

namespace App\Policies\Setting;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class CompanyInvitationPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any company user invitation.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('settings.user_invitation_overview.read');
    }

    /**
     * Determine whether the user can view the company user invitation.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('settings.user_invitation_overview.read');
    }

    /**
     * Determine whether the user can create company user invitation.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('settings.user_invitation_overview.create');
    }

    /**
     * Determine whether the user can update the company user invitation.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('settings.user_invitation_overview.update');
    }

    /**
     * Determine whether the user can delete the company user invitation.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermission('settings.user_invitation_overview.delete');
    }
}
