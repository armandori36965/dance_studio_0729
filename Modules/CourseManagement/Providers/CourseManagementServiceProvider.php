<?php

namespace Modules\CourseManagement\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class CourseManagementServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'CourseManagement';

    protected string $moduleNameLower = 'coursemanagement';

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
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
        
        // 綁定 Repository 介面
        $this->bindRepositories();
        
        // 註冊 Command Handlers
        $this->registerCommandHandlers();
        
        // 註冊 Query Handlers
        $this->registerQueryHandlers();
    }

    /**
     * Register commands in the format of Command::class
     */
    protected function registerCommands(): void
    {
        // $this->commands([]);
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
        $sourcePath = module_path($this->moduleName, 'Resources/views');

        $this->publishes([$sourcePath => $viewPath], ['views', $this->moduleNameLower.'-module-views']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->moduleNameLower);

        $componentNamespace = str_replace('/', '\\', config('modules.namespace').'\\'.$this->moduleName.'\\'.ltrim(config('modules.paths.generator.component-class.path'), config('modules.paths.app_folder','')));
        Blade::componentNamespace($componentNamespace, $this->moduleNameLower);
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

    /**
     * 綁定 Repository 介面
     */
    private function bindRepositories(): void
    {
        // 課程儲存庫
        $this->app->bind(
            \Modules\CourseManagement\Domain\Repositories\CourseRepositoryInterface::class,
            \Modules\CourseManagement\Infrastructure\Repositories\EloquentCourseRepository::class
        );
        
        // 報名儲存庫
        $this->app->bind(
            \Modules\CourseManagement\Domain\Repositories\EnrollmentRepositoryInterface::class,
            \Modules\CourseManagement\Infrastructure\Repositories\EloquentEnrollmentRepository::class
        );
    }

    /**
     * 註冊 Command Handlers
     */
    private function registerCommandHandlers(): void
    {
        $commandBus = $this->app->make(\Modules\Shared\Application\CommandBus::class);

        // 註冊課程管理相關的命令處理器
        $commandBus->register(
            \Modules\CourseManagement\Application\Commands\CreateCourseCommand::class,
            \Modules\CourseManagement\Application\CommandHandlers\CreateCourseCommandHandler::class
        );
    }

    /**
     * 註冊 Query Handlers
     */
    private function registerQueryHandlers(): void
    {
        $queryBus = $this->app->make(\Modules\Shared\Application\QueryBus::class);

        // 註冊課程管理相關的查詢處理器
        $queryBus->register(
            \Modules\CourseManagement\Application\Queries\GetCoursesQuery::class,
            \Modules\CourseManagement\Application\QueryHandlers\GetCoursesQueryHandler::class
        );
        
        // 註冊新的查詢處理器
        $queryBus->register(
            \Modules\CourseManagement\Application\Queries\GetCourseQuery::class,
            \Modules\CourseManagement\Application\QueryHandlers\GetCourseQueryHandler::class
        );
    }
}
