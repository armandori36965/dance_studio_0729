<?php

namespace Modules\UserManagement\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Modules\UserManagement\Application\Commands\CreateUserCommand;
use Modules\UserManagement\Application\Commands\UpdateUserCommand;
use Modules\UserManagement\Application\Commands\DeleteUserCommand;
use Modules\UserManagement\Application\Commands\AssignRoleCommand;
use Modules\UserManagement\Application\Commands\DeleteRoleCommand;
use Modules\UserManagement\Application\Commands\DeletePermissionCommand;
use Modules\UserManagement\Application\Commands\CreateRoleCommand;
use Modules\UserManagement\Application\Commands\UpdateRoleCommand;
use Modules\UserManagement\Application\Commands\AssignPermissionsToRoleCommand;
use Modules\UserManagement\Application\Commands\CreatePermissionCommand;
use Modules\UserManagement\Application\Commands\UpdatePermissionCommand;
use Modules\UserManagement\Application\Commands\BatchCreatePermissionsCommand;
use Modules\UserManagement\Application\Commands\BatchDeleteRolesCommand;
use Modules\UserManagement\Application\Commands\BatchAssignPermissionsToRolesCommand;
use Modules\UserManagement\Application\Commands\BatchDeletePermissionsCommand;
use Modules\UserManagement\Application\Queries\GetUserQuery;
use Modules\UserManagement\Application\Queries\ListUsersQuery;
use Modules\UserManagement\Application\Queries\GetUserStatsQuery;
use Modules\UserManagement\Application\Queries\GetUserManagementStatsQuery;
use Modules\UserManagement\Application\Queries\GetRecentUsersQuery;
use Modules\UserManagement\Application\Queries\ListRolesQuery;
use Modules\UserManagement\Application\Queries\ListPermissionsQuery;
use Modules\UserManagement\Application\Queries\GetRoleQuery;
use Modules\UserManagement\Application\Queries\GetPermissionQuery;
use Modules\UserManagement\Application\Queries\GetRoleWithPermissionsQuery;
use Modules\UserManagement\Application\Queries\GetAvailablePermissionsQuery;
use Modules\UserManagement\Application\Queries\GetPermissionWithRolesQuery;
use Modules\UserManagement\Application\Queries\GetModulePermissionsQuery;
use Modules\UserManagement\Application\CommandHandlers\CreateUserCommandHandler;
use Modules\UserManagement\Application\CommandHandlers\UpdateUserCommandHandler;
use Modules\UserManagement\Application\CommandHandlers\DeleteUserCommandHandler;
use Modules\UserManagement\Application\CommandHandlers\AssignRoleCommandHandler;
use Modules\UserManagement\Application\CommandHandlers\DeleteRoleCommandHandler;
use Modules\UserManagement\Application\CommandHandlers\DeletePermissionCommandHandler;
use Modules\UserManagement\Application\CommandHandlers\CreateRoleCommandHandler;
use Modules\UserManagement\Application\CommandHandlers\UpdateRoleCommandHandler;
use Modules\UserManagement\Application\CommandHandlers\AssignPermissionsToRoleCommandHandler;
use Modules\UserManagement\Application\CommandHandlers\CreatePermissionCommandHandler;
use Modules\UserManagement\Application\CommandHandlers\UpdatePermissionCommandHandler;
use Modules\UserManagement\Application\CommandHandlers\BatchCreatePermissionsCommandHandler;
use Modules\UserManagement\Application\CommandHandlers\BatchDeleteRolesCommandHandler;
use Modules\UserManagement\Application\CommandHandlers\BatchAssignPermissionsToRolesCommandHandler;
use Modules\UserManagement\Application\CommandHandlers\BatchDeletePermissionsCommandHandler;
use Modules\UserManagement\Application\QueryHandlers\GetUserQueryHandler;
use Modules\UserManagement\Application\QueryHandlers\ListUsersQueryHandler;
use Modules\UserManagement\Application\QueryHandlers\GetUserStatsQueryHandler;
use Modules\UserManagement\Application\QueryHandlers\GetUserManagementStatsQueryHandler;
use Modules\UserManagement\Application\QueryHandlers\GetRecentUsersQueryHandler;
use Modules\UserManagement\Application\QueryHandlers\GetRoleQueryHandler;
use Modules\UserManagement\Application\QueryHandlers\GetPermissionQueryHandler;
use Modules\UserManagement\Application\QueryHandlers\GetRoleWithPermissionsQueryHandler;
use Modules\UserManagement\Application\QueryHandlers\GetAvailablePermissionsQueryHandler;
use Modules\UserManagement\Application\QueryHandlers\GetPermissionWithRolesQueryHandler;
use Modules\UserManagement\Application\QueryHandlers\GetModulePermissionsQueryHandler;
use Modules\UserManagement\Domain\Repositories\UserRepositoryInterface;
use Modules\UserManagement\Domain\Repositories\RoleRepositoryInterface;
use Modules\UserManagement\Domain\Services\UserValidationService;
use Modules\UserManagement\Infrastructure\Repositories\EloquentUserRepository;
use Modules\UserManagement\Infrastructure\Repositories\EloquentRoleRepository;
use Modules\UserManagement\Infrastructure\Services\UserManagementCacheService;

class UserManagementServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'UserManagement';

    protected string $moduleNameLower = 'usermanagement';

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
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
        $this->registerBindings();
        $this->registerCommandHandlers();
        $this->registerQueryHandlers();
    }

    /**
     * 註冊依賴綁定
     */
    protected function registerBindings(): void
    {
        // 註冊 Repository 綁定
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(RoleRepositoryInterface::class, EloquentRoleRepository::class);

        // 註冊 Domain Services
        $this->app->singleton(UserValidationService::class);

        // 註冊快取服務
        $this->app->singleton(UserManagementCacheService::class);
    }

    /**
     * 註冊命令處理器
     */
    protected function registerCommandHandlers(): void
    {
        $commandBus = $this->app->make(\Modules\Shared\Application\CommandBus::class);

        $commandBus->register(CreateUserCommand::class, CreateUserCommandHandler::class);
        $commandBus->register(UpdateUserCommand::class, UpdateUserCommandHandler::class);
        $commandBus->register(DeleteUserCommand::class, DeleteUserCommandHandler::class);
        $commandBus->register(AssignRoleCommand::class, AssignRoleCommandHandler::class);
        $commandBus->register(DeleteRoleCommand::class, DeleteRoleCommandHandler::class);
        $commandBus->register(DeletePermissionCommand::class, DeletePermissionCommandHandler::class);
        $commandBus->register(CreateRoleCommand::class, CreateRoleCommandHandler::class);
        $commandBus->register(UpdateRoleCommand::class, UpdateRoleCommandHandler::class);
        $commandBus->register(AssignPermissionsToRoleCommand::class, AssignPermissionsToRoleCommandHandler::class);
        $commandBus->register(CreatePermissionCommand::class, CreatePermissionCommandHandler::class);
        $commandBus->register(UpdatePermissionCommand::class, UpdatePermissionCommandHandler::class);
        $commandBus->register(BatchCreatePermissionsCommand::class, BatchCreatePermissionsCommandHandler::class);
        $commandBus->register(BatchDeleteRolesCommand::class, BatchDeleteRolesCommandHandler::class);
        $commandBus->register(BatchAssignPermissionsToRolesCommand::class, BatchAssignPermissionsToRolesCommandHandler::class);
        $commandBus->register(BatchDeletePermissionsCommand::class, BatchDeletePermissionsCommandHandler::class);
    }

    /**
     * 註冊查詢處理器
     */
    protected function registerQueryHandlers(): void
    {
        $queryBus = $this->app->make(\Modules\Shared\Application\QueryBus::class);

        $queryBus->register(GetUserQuery::class, GetUserQueryHandler::class);
        $queryBus->register(ListUsersQuery::class, ListUsersQueryHandler::class);
        $queryBus->register(GetUserStatsQuery::class, GetUserStatsQueryHandler::class);
        $queryBus->register(GetUserManagementStatsQuery::class, GetUserManagementStatsQueryHandler::class);
        $queryBus->register(GetRecentUsersQuery::class, GetRecentUsersQueryHandler::class);
        $queryBus->register(ListRolesQuery::class, \Modules\UserManagement\Application\QueryHandlers\ListRolesQueryHandler::class);
        $queryBus->register(ListPermissionsQuery::class, \Modules\UserManagement\Application\QueryHandlers\ListPermissionsQueryHandler::class);
        $queryBus->register(GetRoleQuery::class, GetRoleQueryHandler::class);
        $queryBus->register(GetPermissionQuery::class, GetPermissionQueryHandler::class);
        $queryBus->register(GetRoleWithPermissionsQuery::class, GetRoleWithPermissionsQueryHandler::class);
        $queryBus->register(GetAvailablePermissionsQuery::class, GetAvailablePermissionsQueryHandler::class);
        $queryBus->register(GetPermissionWithRolesQuery::class, GetPermissionWithRolesQueryHandler::class);
        $queryBus->register(GetModulePermissionsQuery::class, GetModulePermissionsQueryHandler::class);
    }

    /**
     * Register commands in the format of Command::class
     */
    protected function registerCommands(): void
    {
        $this->commands([
            \Modules\UserManagement\Console\Commands\CheckPermissionsCommand::class,
            \Modules\UserManagement\Console\Commands\ClearUserManagementCacheCommand::class,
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

        $sourcePath = module_path($this->moduleName, 'Resources/views');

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

    /**
     * 註冊中間件
     */
    protected function registerMiddleware(): void
    {
        $router = $this->app['router'];

        // 註冊用戶管理權限中間件
        $router->aliasMiddleware('usermanagement.permission', \Modules\UserManagement\Http\Middleware\UserPermissionMiddleware::class);

        // 註冊用戶管理驗證中間件（如果需要）
        $router->aliasMiddleware('usermanagement.validation', \Modules\UserManagement\Http\Middleware\UserValidationMiddleware::class);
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
