<?php

namespace App\Providers;

use App\Repositories\Auth\AuthRepository;
use App\Repositories\Auth\AuthRepositoryInterface;
use App\Repositories\Dashboard\Company\CompanyRepository;
use App\Repositories\Dashboard\Company\CompanyRepositoryInterface;
use App\Repositories\Dashboard\Project\ProjectRepository;
use App\Repositories\Dashboard\Project\ProjectRepositoryInterface;
use App\Repositories\Dashboard\Profile\ProfileRepository;
use App\Repositories\Dashboard\Profile\ProfileRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Bind the interface to the implementation
        $this->app->bind(ProjectRepositoryInterface::class, ProjectRepository::class);
        $this->app->bind(AuthRepositoryInterface::class, AuthRepository::class);
        $this->app->bind(ProfileRepositoryInterface::class, ProfileRepository::class);
        $this->app->bind(CompanyRepositoryInterface::class, CompanyRepository::class);
    }

    public function boot()
    {
        //
    }
}
