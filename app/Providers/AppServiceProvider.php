<?php

namespace App\Providers;

use App\Services\Impl\RoleServiceImpl;
use App\Services\Impl\UserServiceImpl;
use App\Services\RoleService;
use App\Services\UserService;
use Illuminate\Support\ServiceProvider;
use App\Services\AchievementService;
use App\Services\Impl\AchievementServiceImpl;
use App\Services\StudentGroupService;
use App\Services\Impl\StudentGroupServiceImpl;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(RoleService::class, RoleServiceImpl::class);
        $this->app->bind(UserService::class, UserServiceImpl::class);
        $this->app->bind(AchievementService::class, AchievementServiceImpl::class);
        $this->app->bind(StudentGroupService::class, StudentGroupServiceImpl::class);
    }
}
