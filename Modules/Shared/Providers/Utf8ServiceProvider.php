<?php

namespace Modules\Shared\Providers;

use Illuminate\Support\ServiceProvider;

class Utf8ServiceProvider extends ServiceProvider
{
    /**
     * 註冊服務
     */
    public function register(): void
    {
        //
    }

    /**
     * 啟動服務
     * 強制設定 UTF-8 編碼，防止字符編碼轉換導致的亂碼
     */
    public function boot(): void
    {
        // 強制設定 PHP 內部編碼為 UTF-8
        if (function_exists('mb_internal_encoding')) {
            mb_internal_encoding('UTF-8');
        }
        
        if (function_exists('mb_http_output')) {
            mb_http_output('UTF-8');
        }
        
        if (function_exists('mb_http_input')) {
            mb_http_input('G'); // GET
            mb_http_input('P'); // POST
            mb_http_input('C'); // COOKIE
        }
        
        // 設定時區為亞洲/台北（支援中文環境）
        date_default_timezone_set('Asia/Taipei');
        
        // 設定 locale 為中文繁體
        setlocale(LC_ALL, 'zh_TW.UTF-8', 'zh_TW', 'zh');
        
        // 記錄 UTF-8 設定狀態
        \Illuminate\Support\Facades\Log::info('UTF-8 編碼已強制設定', [
            'mb_internal_encoding' => function_exists('mb_internal_encoding') ? mb_internal_encoding() : 'N/A',
            'mb_http_output' => function_exists('mb_http_output') ? mb_http_output() : 'N/A',
            'timezone' => date_default_timezone_get(),
            'locale' => setlocale(LC_ALL, 0),
        ]);
    }
}
