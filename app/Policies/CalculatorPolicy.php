<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CalculatorPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any calculator.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('project.project_calculator.read');
    }

    /**
     * Determine whether the user can view the calculator.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('project.project_calculator.read');
    }

    /**
     * Determine whether the user can create calculator.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('project.project_calculator.create');
    }

    /**
     * Determine whether the user can update the calculator.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('project.project_calculator.update');
    }

    /**
     * Determine whether the user can delete the calculator.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermission('project.project_calculator.delete');
    }
}
