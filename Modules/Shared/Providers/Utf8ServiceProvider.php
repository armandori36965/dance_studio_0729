<?php

namespace Modules\Shared\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * UTF-8 編碼服務提供者
 *
 * 負責註冊 UTF-8 編碼相關的服務和中間件
 */
class Utf8ServiceProvider extends ServiceProvider
{
    /**
     * 註冊服務
     */
    public function register(): void
    {
        // 設定預設字符編碼為 UTF-8
        if (!headers_sent()) {
            header('Content-Type: text/html; charset=utf-8');
        }

        // 設定內部編碼
        mb_internal_encoding('UTF-8');
        mb_http_output('UTF-8');

        // 設定預設時區
        date_default_timezone_set('Asia/Taipei');
    }

    /**
     * 啟動服務
     */
    public function boot(): void
    {
        // 確保所有輸出都使用 UTF-8 編碼
        if (function_exists('mb_http_output')) {
            mb_http_output('UTF-8');
        }

        // 設定資料庫連接的字符集
        $this->configureDatabaseCharset();
    }

    /**
     * 配置資料庫字符集
     */
    protected function configureDatabaseCharset(): void
    {
        // 在資料庫連接建立後設定字符集
        $this->app->booted(function () {
            $connections = config('database.connections');

            foreach ($connections as $name => $config) {
                if (isset($config['charset'])) {
                    // 確保資料庫連接使用 UTF-8 字符集
                    $config['charset'] = 'utf8mb4';
                    $config['collation'] = 'utf8mb4_unicode_ci';

                    config(["database.connections.{$name}" => $config]);
                }
            }
        });
    }
}
