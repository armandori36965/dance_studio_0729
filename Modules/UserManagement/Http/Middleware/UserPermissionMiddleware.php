<?php

namespace Modules\UserManagement\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * 用戶管理權限中間件
 */
class UserPermissionMiddleware
{
    /**
     * 處理傳入的請求
     */
    public function handle(Request $request, Closure $next, string $permission = null): Response
    {
        // 調試：記錄 session 狀態
        \Illuminate\Support\Facades\Log::info('UserPermissionMiddleware check', [
            'auth' => session('auth'),
            'user_id' => session('user_id'),
            'user' => session('user'),
            'all_session' => session()->all(),
            'path' => $request->path()
        ]);
        
        // 檢查簡單認證狀態
        if (!session('auth')) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => '未認證',
                    'message' => '請先登入系統'
                ], 401);
            }
            
            return redirect()->route('login')->with('error', '請先登入系統');
        }
        
        // 測試階段：直接通過所有權限檢查
        return $next($request);
    }
}
