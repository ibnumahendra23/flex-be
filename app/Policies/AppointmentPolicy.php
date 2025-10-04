<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class AppointmentPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any appointments.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('planning.agenda.read');
    }

    /**
     * Determine whether the user can view the appointments.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('planning.agenda.read');
    }

    /**
     * Determine whether the user can create appointments.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('planning.agenda.create');
    }

    /**
     * Determine whether the user can update the appointments.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('planning.agenda.update');
    }

    /**
     * Determine whether the user can delete the appointments.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermission('planning.agenda.delete');
    }

    /**
     * Determine whether the user can delete the appointments.
     */
    public function viewDayPlanning(User $user): bool
    {
        return $user->hasPermission('planning.day_planning.read');
    }
}
