<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Cache\CacheManager;

class ModulesServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // 註冊 files 服務（Laravel Modules 需要）
        $this->app->singleton('files', function ($app) {
            return new Filesystem;
        });

        // 註冊 cache 服務（Laravel Modules 需要）
        $this->app->singleton('cache', function ($app) {
            return new CacheManager($app);
        });

        // 註冊 cache.store 服務
        $this->app->singleton('cache.store', function ($app) {
            return $app['cache']->driver();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
