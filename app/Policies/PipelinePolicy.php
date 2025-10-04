<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class PipelinePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any pipelines.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('pipeline.read');
    }

    /**
     * Determine whether the user can view the pipelines.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('pipeline.read');
    }

    /**
     * Determine whether the user can create pipelines.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('pipeline.create');
    }

    /**
     * Determine whether the user can update the pipelines.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('pipeline.update');
    }

    /**
     * Determine whether the user can delete the pipelines.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermission('pipeline.delete');
    }
}
