<?php

namespace App\Providers;

use App\Repositories\Dashboard\Project\ProjectRepository;
use App\Repositories\Dashboard\Project\ProjectRepositoryInterface;
use App\Repositories\UserRepository;
use App\Repositories\UserRepositoryInterface;
use App\Repositories\Dashboard\Profile\ProfileRepository;
use App\Repositories\Dashboard\Profile\ProfileRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Bind the interface to the implementation
        $this->app->bind(ProjectRepositoryInterface::class, ProjectRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(ProfileRepositoryInterface::class, ProfileRepository::class);
    }

    public function boot()
    {
        //
    }
}
