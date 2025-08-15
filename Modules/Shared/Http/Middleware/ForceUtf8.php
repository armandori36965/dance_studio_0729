<?php

namespace Modules\Shared\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceUtf8
{
    /**
     * 強制使用 UTF-8 編碼的中間件
     * 防止字符編碼轉換導致的亂碼問題
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 設定 HTTP 響應頭，強制 UTF-8 編碼
        $response = $next($request);
        
        // 設定 Content-Type 為 UTF-8
        $response->headers->set('Content-Type', 'text/html; charset=UTF-8');
        
        // 設定其他 UTF-8 相關標頭
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        
        // 確保 PHP 內部編碼設定
        if (function_exists('mb_internal_encoding')) {
            mb_internal_encoding('UTF-8');
        }
        
        if (function_exists('mb_http_output')) {
            mb_http_output('UTF-8');
        }
        
        return $response;
    }
}
