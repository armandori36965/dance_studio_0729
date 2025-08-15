<?php

namespace Modules\Shared\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Modules\Shared\Infrastructure\Services\ConfigurationService;
use Modules\Shared\Infrastructure\Services\ErrorTracker;
use Modules\Shared\Infrastructure\Services\TransactionService;
use Modules\Shared\Infrastructure\Services\ValidationService;
use Modules\Shared\Infrastructure\Cache\CacheService;
use Modules\Shared\Infrastructure\Cache\CacheRepository;
use Modules\Shared\Infrastructure\Cache\Strategies\RedisCacheStrategy;
use Modules\Shared\Infrastructure\Cache\Strategies\FileCacheStrategy;
use Modules\Shared\Infrastructure\Queue\QueueService;
use Modules\Shared\Infrastructure\Security\JwtService;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\Shared\Infrastructure\Security\DataEncryptionService;

class SharedServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Shared';

    protected string $moduleNameLower = 'shared';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        $this->registerCommands();
        $this->registerCommandSchedules();
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->registerMiddleware();
        $this->registerEventListeners();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
        
        // 註冊 CQRS 基礎設施
        $this->registerCqrsInfrastructure();
        
        // 註冊服務
        $this->registerServices();
        
        // 註冊快取策略
        $this->registerCacheStrategies();
        
        // 註冊佇列服務
        $this->registerQueueServices();
    }

    /**
     * 註冊 CQRS 基礎設施
     */
    private function registerCqrsInfrastructure(): void
    {
        // 註冊 CommandBus
        $this->app->singleton(
            \Modules\Shared\Application\CommandBus::class,
            \Modules\Shared\Infrastructure\Bus\LaravelCommandBus::class
        );

        // 註冊 Infrastructure CommandBus
        $this->app->singleton(
            \Modules\Shared\Infrastructure\Bus\CommandBus::class,
            \Modules\Shared\Infrastructure\Bus\LaravelCommandBus::class
        );

        // 註冊 QueryBus
        $this->app->singleton(
            \Modules\Shared\Application\QueryBus::class,
            \Modules\Shared\Infrastructure\Bus\LaravelQueryBus::class
        );

        // 註冊 Infrastructure QueryBus
        $this->app->singleton(
            \Modules\Shared\Infrastructure\Bus\QueryBus::class,
            \Modules\Shared\Infrastructure\Bus\LaravelQueryBus::class
        );

        // 註冊 EventBus
        $this->app->singleton(
            \Modules\Shared\Application\EventBus::class,
            \Modules\Shared\Infrastructure\Bus\LaravelEventBus::class
        );

        // 註冊 Infrastructure EventBus
        $this->app->singleton(
            \Modules\Shared\Infrastructure\Bus\EventBus::class,
            \Modules\Shared\Infrastructure\Bus\LaravelEventBus::class
        );

        // 註冊查詢處理器
        $this->registerQueryHandlers();
        
        // 註冊命令處理器
        $this->registerCommandHandlers();
    }

    /**
     * 註冊查詢處理器
     */
    private function registerQueryHandlers(): void
    {
        $queryBus = $this->app->make(\Modules\Shared\Application\QueryBus::class);

        // 註冊 Shared 模組的查詢處理器
        $queryBus->register(
            \Modules\Shared\Application\Queries\GetUserByIdQuery::class,
            \Modules\Shared\Application\Queries\GetUserByIdQueryHandler::class
        );

        $queryBus->register(
            \Modules\Shared\Application\Queries\GetDashboardStatsQuery::class,
            \Modules\Shared\Application\Queries\GetDashboardStatsQueryHandler::class
        );

        $queryBus->register(
            \Modules\Shared\Application\Queries\GetCampusCoursesQuery::class,
            \Modules\Shared\Application\Queries\GetCampusCoursesQueryHandler::class
        );

        // 註冊 CourseManagement 模組的查詢處理器
        $queryBus->register(
            \Modules\CourseManagement\Application\Queries\GetCoursesQuery::class,
            \Modules\CourseManagement\Application\QueryHandlers\GetCoursesQueryHandler::class
        );

        // 註冊 AttendanceManagement 模組的查詢處理器
        $queryBus->register(
            \Modules\AttendanceManagement\Application\Queries\GetAttendanceQuery::class,
            \Modules\AttendanceManagement\Application\QueryHandlers\GetAttendanceQueryHandler::class
        );

        $queryBus->register(
            \Modules\AttendanceManagement\Application\Queries\ListAttendanceQuery::class,
            \Modules\AttendanceManagement\Application\QueryHandlers\ListAttendanceQueryHandler::class
        );
    }

    /**
     * 註冊命令處理器
     */
    private function registerCommandHandlers(): void
    {
        $commandBus = $this->app->make(\Modules\Shared\Application\CommandBus::class);

        // 註冊 Shared 模組的命令處理器
        $commandBus->register(
            \Modules\Shared\Application\Commands\SendNotificationCommand::class,
            \Modules\Shared\Application\CommandHandlers\SendNotificationCommandHandler::class
        );

        // 註冊 AttendanceManagement 模組的命令處理器
        $commandBus->register(
            \Modules\AttendanceManagement\Application\Commands\MarkAttendanceCommand::class,
            \Modules\AttendanceManagement\Application\CommandHandlers\MarkAttendanceCommandHandler::class
        );

        $commandBus->register(
            \Modules\AttendanceManagement\Application\Commands\UpdateAttendanceCommand::class,
            \Modules\AttendanceManagement\Application\CommandHandlers\UpdateAttendanceCommandHandler::class
        );

        $commandBus->register(
            \Modules\AttendanceManagement\Application\Commands\BatchMarkAttendanceCommand::class,
            \Modules\AttendanceManagement\Application\CommandHandlers\BatchMarkAttendanceCommandHandler::class
        );
    }

    /**
     * 註冊服務
     */
    private function registerServices(): void
    {
        // 註冊通知服務
        $this->app->singleton(NotificationService::class);

        // 註冊配置服務
        $this->app->singleton(ConfigurationService::class);

        // 註冊錯誤追蹤服務
        $this->app->singleton(ErrorTracker::class);

        // 註冊交易服務
        $this->app->singleton(TransactionService::class);

        // 註冊驗證服務
        $this->app->singleton(ValidationService::class);

        // 註冊快取服務
        $this->app->singleton(CacheService::class, function ($app) {
            $strategy = config('cache.default') === 'redis' 
                ? $app->make('cache.strategy.redis')
                : $app->make('cache.strategy.file');
            return new CacheRepository($strategy);
        });
        $this->app->singleton(CacheRepository::class, function ($app) {
            $strategy = config('cache.default') === 'redis' 
                ? $app->make('cache.strategy.redis')
                : $app->make('cache.strategy.file');
            return new CacheRepository($strategy);
        });

        // 註冊佇列服務
        $this->app->singleton(QueueService::class);

        // 註冊資安服務
        $this->app->singleton(JwtService::class);
        $this->app->singleton(PermissionService::class);
        $this->app->singleton(DataEncryptionService::class);
    }

    /**
     * 註冊快取策略
     */
    private function registerCacheStrategies(): void
    {
        // 註冊 Redis 快取策略
        $this->app->singleton('cache.strategy.redis', function ($app) {
            return new RedisCacheStrategy();
        });

        // 註冊檔案快取策略
        $this->app->singleton('cache.strategy.file', function ($app) {
            return new FileCacheStrategy();
        });
    }

    /**
     * 註冊佇列服務
     */
    private function registerQueueServices(): void
    {
        // 註冊佇列服務
        $this->app->singleton('queue.shared', function ($app) {
            return new QueueService();
        });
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
     * 註冊事件監聽器
     */
    private function registerEventListeners(): void
    {
        // 註冊用戶登入監聽器
        $this->app['events']->listen(
            \Illuminate\Auth\Events\Login::class,
            \Modules\Shared\Application\Listeners\UserLoggedInListener::class
        );
    }

    /**
     * Register commands in the format of Command::class
     */
    protected function registerCommands(): void
    {
        $this->commands([
            \Modules\Shared\Console\Commands\TestDataCommand::class,
        ]);
    }

    /**
     * Register command Schedules.
     */
    protected function registerCommandSchedules(): void
    {
        // $this->app->booted(function () {
        //     $schedule = $this->app->make(Schedule::class);
        //     $schedule->command('inspire')->hourly();
        // });
    }

    /**
     * Register translations.
     */
    public function registerTranslations(): void
    {
        $langPath = resource_path('lang/modules/'.$this->moduleNameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->moduleNameLower);
            $this->loadJsonTranslationsFrom($langPath);
        } else {
            $this->loadTranslationsFrom(module_path($this->moduleName, 'Resources/lang'), $this->moduleNameLower);
            $this->loadJsonTranslationsFrom(module_path($this->moduleName, 'Resources/lang'));
        }
    }

    /**
     * Register config.
     */
    protected function registerConfig(): void
    {
        $this->publishes([module_path($this->moduleName, 'Config/config.php') => config_path($this->moduleNameLower.'.php')], 'config');
        $this->mergeConfigFrom(module_path($this->moduleName, 'Config/config.php'), $this->moduleNameLower);
    }

    /**
     * Register views.
     */
    public function registerViews(): void
    {
        $viewPath = resource_path('views/modules/'.$this->moduleNameLower);

        $sourcePath = module_path($this->moduleName, 'Presentation/Views');

        $this->publishes([
            $sourcePath => $viewPath
        ], ['views', $this->moduleNameLower.'-module-views']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->moduleNameLower);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }

    private function getPublishableViewPaths(): array
    {
        $paths = [];
        foreach (config('view.paths') as $path) {
            if (is_dir($path.'/modules/'.$this->moduleNameLower)) {
                $paths[] = $path.'/modules/'.$this->moduleNameLower;
            }
        }
        return $paths;
    }
}
