<?php

namespace App\Policies\Dashboard;

use App\Models\Dashboard\Project;
use App\Models\User;

class ProjectPolicy
{
    public function view(User $user, Project $project): bool
    {
        return $user->hasRole('admin') || $user->id === $project->user_id;
    }

    public function update(User $user, Project $project): bool
    {
        return $user->hasRole('admin') || $user->id === $project->user_id;
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->hasRole('admin');
    }
}
