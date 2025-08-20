<?php

namespace Modules\Shared\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * 強制 UTF-8 編碼中間件
 *
 * 確保所有 HTTP 響應都使用 UTF-8 編碼
 */
class ForceUtf8
{
    /**
     * 處理傳入的請求
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 設定請求的字符編碼
        $request->setDefaultLocale('zh_TW');

        // 處理響應
        $response = $next($request);

        // 確保響應使用 UTF-8 編碼
        if ($response instanceof Response) {
            // 設定 Content-Type 為 UTF-8
            $contentType = $response->headers->get('Content-Type');

            if ($contentType && !str_contains($contentType, 'charset')) {
                $response->headers->set('Content-Type', $contentType . '; charset=utf-8');
            } elseif (!$contentType) {
                $response->headers->set('Content-Type', 'text/html; charset=utf-8');
            }

            // 設定其他 UTF-8 相關的標頭
            $response->headers->set('X-Content-Type-Options', 'nosniff');
        }

        return $response;
    }
}
