<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class LeadPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any leads.
     */
    public function viewAny(User $user): bool
    {
        // Implement your logic here (e.g., check role or permission)
        // dd($user->hasPermission('lead.view'));
        return $user->hasPermission('lead.viewAny');
    }

    /**
     * Determine whether the user can view the lead.
     */
    public function view(User $user, Lead $lead): bool
    {
        // Allow if user owns the lead or has permission
        // return $user->id === $lead->user_id || $user->hasPermission('lead.view');
        return $user->hasPermission('lead.view');
    }

    /**
     * Determine whether the user can create leads.
     */
    public function create(User $user): bool
    {
        // return $user->hasPermission('lead.create');
        return $user->hasPermission('lead.create');
    }

    /**
     * Determine whether the user can update the lead.
     */
    public function update(User $user, Lead $lead): bool
    {
        // return $user->id === $lead->user_id || $user->hasPermission('lead.update');
        return $user->hasPermission('lead.update');
    }

    /**
     * Determine whether the user can delete the lead.
     */
    public function delete(User $user, Lead $lead): bool
    {
        // return $user->id === $lead->user_id || $user->hasPermission('lead.delete');
        return $user->hasPermission('lead.delete');
    }

    /**
     * Determine whether the user can delete multiple leads.
     */
    public function destroy(User $user): bool
    {
        // return $user->hasPermission('lead.destroy');
        return true;
    }

    /**
     * Determine whether the user can force delete the lead.
     */
    public function forceDelete(User $user, Lead $lead): bool
    {
        // return $user->hasPermission('lead.forceDelete');
        return true;
    }
}
