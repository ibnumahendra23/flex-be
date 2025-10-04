<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class FaqPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any faqs.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('help.faq.read');
    }

    /**
     * Determine whether the user can view the faqs.
     */
    public function view(User $user): bool
    {
        return $user->hasPermission('help.faq.read');
    }

    /**
     * Determine whether the user can create faqs.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('help.faq.create');
    }

    /**
     * Determine whether the user can update the faqs.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('help.faq.update');
    }

    /**
     * Determine whether the user can delete the faqs.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermission('help.faq.delete');
    }
}
