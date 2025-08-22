<?php

namespace Modules\Shared\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\Shared\Infrastructure\Security\JwtService;
use Modules\Shared\Infrastructure\Security\DataEncryptionService;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Modules\Shared\Infrastructure\Services\ConfigurationService;
use Modules\Shared\Infrastructure\Services\ErrorTracker;

/**
 * Shared 模組服務提供者
 */
class SharedServiceProvider extends ServiceProvider
{
    /**
     * 註冊服務
     */
    public function register(): void
    {
        // 註冊 Bus 服務
        $this->registerBusServices();

        // 註冊服務到容器
        $this->app->singleton(PermissionService::class);
        $this->app->singleton(JwtService::class);
        $this->app->singleton(DataEncryptionService::class);
        $this->app->singleton(NotificationService::class);
        $this->app->singleton(ConfigurationService::class);
        $this->app->singleton(ErrorTracker::class);

        // 註冊配置檔案
        $this->mergeConfigFrom(
            __DIR__ . '/../Config/config.php', 'shared'
        );
    }

    /**
     * 註冊 Bus 服務
     */
    private function registerBusServices(): void
    {
        // 註冊 CommandBus
        $this->app->singleton(
            \Modules\Shared\Application\CommandBus::class,
            \Modules\Shared\Infrastructure\Bus\LaravelCommandBus::class
        );

        // 註冊 QueryBus
        $this->app->singleton(
            \Modules\Shared\Application\QueryBus::class,
            \Modules\Shared\Infrastructure\Bus\LaravelQueryBus::class
        );

        // 註冊 EventBus
        $this->app->singleton(
            \Modules\Shared\Application\EventBus::class,
            \Modules\Shared\Infrastructure\Bus\LaravelEventBus::class
        );
    }

    /**
     * 啟動服務
     */
    public function boot(): void
    {
        // 載入路由
        $this->loadRoutesFrom(__DIR__ . '/../Presentation/Routes/web.php');
        $this->loadRoutesFrom(__DIR__ . '/../Presentation/Routes/api.php');

        // 載入視圖
        $this->loadViewsFrom(__DIR__ . '/../Presentation/Views', 'shared');

        // 註冊中間件
        $this->registerMiddleware();

        // 註冊視圖組件
        $this->registerViewComponents();

        // 註冊事件監聽器
        $this->registerEventListeners();
    }

    /**
     * 註冊中間件
     */
    private function registerMiddleware(): void
    {
        $this->app['router']->aliasMiddleware('jwt.auth', \Modules\Shared\Presentation\Middleware\AuthenticateJwt::class);
        $this->app['router']->aliasMiddleware('permission', \Modules\Shared\Presentation\Middleware\AuthorizePermission::class);
    }

    /**
     * 註冊視圖組件
     */
    private function registerViewComponents(): void
    {
        // 全域變數
        View::composer('*', function ($view) {
            $view->with('appName', config('app.name'));
            $view->with('appVersion', config('app.version', '1.0.0'));
        });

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

    /**
     * 註冊事件監聽器
     */
    private function registerEventListeners(): void
    {
        // 註冊用戶登入事件監聽器
        $this->app['events']->listen(
            \Illuminate\Auth\Events\Login::class,
            \Modules\Shared\Application\Listeners\UserLoggedInListener::class
        );
    }
}
