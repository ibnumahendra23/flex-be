<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProjectPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any projects.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('project.project_overview.read');
    }

    /**
     * Determine whether the user can view the projects.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('project.project_overview.read');
    }

    /**
     * Determine whether the user can create projects.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('project.project_overview.create');
    }

    /**
     * Determine whether the user can update the projects.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('project.project_overview.update');
    }

    /**
     * Determine whether the user can delete the projects.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermission('project.project_overview.delete');
    }
}
