<?php

namespace Modules\Shared\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class PermissionServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // 註冊權限檢查組件
        $this->registerPermissionComponents();
    }

    /**
     * 註冊權限檢查組件
     */
    private function registerPermissionComponents(): void
    {
        // 單一權限檢查組件
        Blade::component('shared::components.permissions.check', 'permission-check');

        // 多權限檢查組件
        Blade::component('shared::components.permissions.check-any', 'permission-check-any');

        // 角色檢查組件
        Blade::component('shared::components.permissions.check-role', 'permission-check-role');
    }
}
