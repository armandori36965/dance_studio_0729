<?php

namespace App\Providers;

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
        // 暫時清空，等待重新建立模組
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // 暫時清空，等待重新建立權限系統
    }
}
