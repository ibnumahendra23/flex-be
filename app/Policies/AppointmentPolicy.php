<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AppointmentPolicy
{
    /**
     * Determine whether the user can view any appointments.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasVerifiedEmail() && $user->company;
    }

    /**
     * Determine whether the user can view the appointment.
     */
    public function view(User $user, Appointment $appointment): bool
    {
        return $user->hasVerifiedEmail() && 
               $user->company && 
               $appointment->lead->company_id === $user->company->id;
    }

    /**
     * Determine whether the user can create appointments.
     */
    public function create(User $user): bool
    {
        return $user->hasVerifiedEmail() && $user->company;
    }

    /**
     * Determine whether the user can update the appointment.
     */
    public function update(User $user, Appointment $appointment): bool
    {
        return $user->hasVerifiedEmail() && 
               $user->company && 
               $appointment->lead->company_id === $user->company->id;
    }

    /**
     * Determine whether the user can delete the appointment.
     */
    public function delete(User $user, Appointment $appointment): bool
    {
        return $user->hasVerifiedEmail() && 
               $user->company && 
               $appointment->lead->company_id === $user->company->id &&
               !in_array($appointment->status, ['completed']);
    }

    /**
     * Determine whether the user can restore the appointment.
     */
    public function restore(User $user, Appointment $appointment): bool
    {
        return $user->hasVerifiedEmail() && 
               $user->company && 
               $appointment->lead->company_id === $user->company->id;
    }

    /**
     * Determine whether the user can permanently delete the appointment.
     */
    public function forceDelete(User $user, Appointment $appointment): bool
    {
        return $user->hasVerifiedEmail() && 
               $user->company && 
               $appointment->lead->company_id === $user->company->id;
    }
}
