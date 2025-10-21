<?php

namespace App\Policies\Setting;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class CompanyAgendaPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any setting company agenda.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('settings.agenda.read');
    }

    /**
     * Determine whether the user can view the setting company agenda.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('settings.agenda.read');
    }

    /**
     * Determine whether the user can update the setting company agenda.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('settings.agenda.update');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('settings.agenda.create');
    }
}
