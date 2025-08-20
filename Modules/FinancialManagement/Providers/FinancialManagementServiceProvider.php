<?php

namespace Modules\FinancialManagement\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class FinancialManagementServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'FinancialManagement';

    protected string $moduleNameLower = 'financialmanagement';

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

        // 註冊 CQRS 基礎設施
        $this->registerCqrsInfrastructure();

        // 註冊事件監聽器
        $this->registerEventListeners();
    }

    /**
     * 註冊 CQRS 基礎設施
     */
    private function registerCqrsInfrastructure(): void
    {
        // 註冊儲存庫
        $this->registerRepositories();

        // 註冊查詢處理器
        $this->registerQueryHandlers();

        // 註冊命令處理器
        $this->registerCommandHandlers();
    }

    /**
     * 註冊儲存庫
     */
    private function registerRepositories(): void
    {
        // 綁定 PaymentRepositoryInterface 到具體實作
        $this->app->bind(
            \Modules\FinancialManagement\Domain\Repositories\PaymentRepositoryInterface::class,
            \Modules\FinancialManagement\Infrastructure\Repositories\EloquentPaymentRepository::class
        );
    }

    /**
     * 註冊查詢處理器
     */
    private function registerQueryHandlers(): void
    {
        $queryBus = $this->app->make(\Modules\Shared\Application\QueryBus::class);

        // 註冊 FinancialManagement 模組的查詢處理器
        $queryBus->register(
            \Modules\FinancialManagement\Application\Queries\GetPaymentsQuery::class,
            \Modules\FinancialManagement\Application\QueryHandlers\GetPaymentsQueryHandler::class
        );
    }

    /**
     * 註冊命令處理器
     */
    private function registerCommandHandlers(): void
    {
        $commandBus = $this->app->make(\Modules\Shared\Application\CommandBus::class);

        // 註冊 FinancialManagement 模組的命令處理器
        $commandBus->register(
            \Modules\FinancialManagement\Application\Commands\CreatePaymentCommand::class,
            \Modules\FinancialManagement\Application\CommandHandlers\CreatePaymentCommandHandler::class
        );

        $commandBus->register(
            \Modules\FinancialManagement\Application\Commands\UpdatePaymentCommand::class,
            \Modules\FinancialManagement\Application\CommandHandlers\UpdatePaymentCommandHandler::class
        );
    }

    /**
     * 註冊事件監聽器
     */
    private function registerEventListeners(): void
    {
        $this->app->make('events')->listen(
            \Modules\FinancialManagement\Domain\Events\PaymentProcessed::class,
            \Modules\FinancialManagement\Application\Listeners\PaymentProcessedListener::class
        );

        $this->app->make('events')->listen(
            \Modules\FinancialManagement\Domain\Events\InvoiceGenerated::class,
            \Modules\FinancialManagement\Application\Listeners\InvoiceGeneratedListener::class
        );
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
}
