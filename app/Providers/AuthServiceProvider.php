<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\Lead;
use App\Models\Permission;
use App\Policies\AppointmentPolicy;
use App\Policies\LeadPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // Appointment::class => AppointmentPolicy::class,
        Lead::class => LeadPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Ambil semua permission dari DB
        // $permissions = Permission::all();

        // foreach ($permissions as $permission) {
        //     Gate::define($permission->name, function ($user) use ($permission) {
        //         return $user->hasPermission($permission->name); // trait dipanggil dari $user
        //     });
        // }
    }
}
