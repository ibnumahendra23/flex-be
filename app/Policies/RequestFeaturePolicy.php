<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RequestFeaturePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any request feaature.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('help.request_idea.read');
    }

    /**
     * Determine whether the user can view the request feaature.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('help.request_idea.read');
    }

    /**
     * Determine whether the user can create request feaature.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('help.request_idea.create');
    }

    /**
     * Determine whether the user can update the request feaature.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('help.request_idea.update');
    }

    /**
     * Determine whether the user can delete the request feaature.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermission('help.request_idea.delete');
    }
}
