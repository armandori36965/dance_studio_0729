<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // 註冊強制 UTF-8 編碼中間件
        $middleware->alias([
            'force.utf8' => \Modules\Shared\Http\Middleware\ForceUtf8::class,
            'auth' => \App\Http\Middleware\Authenticate::class,
        ]);

        // 全域套用 UTF-8 中間件
        $middleware->web(append: [
            \Modules\Shared\Http\Middleware\ForceUtf8::class,
        ]);
    })
    ->withCommands([
        // 註冊資料庫遷移命令
        \Illuminate\Database\Console\Migrations\MigrateCommand::class,
        \Illuminate\Database\Console\Migrations\StatusCommand::class,
        \Illuminate\Database\Console\Migrations\RollbackCommand::class,
        \Illuminate\Database\Console\Migrations\RefreshCommand::class,
        \Illuminate\Database\Console\Migrations\FreshCommand::class,
        \Illuminate\Database\Console\Migrations\ResetCommand::class,
        \Illuminate\Database\Console\Migrations\InstallCommand::class,
        \Illuminate\Database\Console\Migrations\MigrateMakeCommand::class,
    ])
    ->withProviders([
        // 註冊所有服務提供者
        App\Providers\AppServiceProvider::class,
        App\Providers\AuthServiceProvider::class,
        App\Providers\EventServiceProvider::class,
        \Modules\Shared\Providers\Utf8ServiceProvider::class,

        // 模組服務提供者（必須在 Laravel Modules 之前註冊）
        App\Providers\ModulesServiceProvider::class,

        // Laravel Modules 服務提供者
        \Nwidart\Modules\LaravelModulesServiceProvider::class,

        // Shared 模組服務提供者
        \Modules\Shared\Providers\SharedServiceProvider::class,
    ])
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
