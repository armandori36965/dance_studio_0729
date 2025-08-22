<?php

namespace Modules\Shared\Presentation\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Modules\Shared\Domain\Exceptions\AuthorizationException;
use Modules\Shared\Infrastructure\Security\PermissionService;

/**
 * 權限檢查中間件
 * 根據 DDD 開發指南實作
 */
class AuthorizePermission
{
    /**
     * 權限服務
     */
    private PermissionService $permissionService;

    /**
     * 建構函數
     */
    public function __construct(PermissionService $permissionService)
    {
        $this->permissionService = $permissionService;
    }

    /**
     * 處理請求
     *
     * @param Request $request
     * @param Closure $next
     * @param string $permission 權限名稱
     * @return JsonResponse|RedirectResponse
     */
    public function handle(Request $request, Closure $next, string $permission)
    {
        try {
            // 檢查用戶是否有指定權限
            $this->permissionService->checkPermission($permission);

            return $next($request);
        } catch (AuthorizationException $e) {
            // 記錄權限檢查失敗
            Log::warning('權限檢查失敗', [
                'user_id' => Auth::id(),
                'permission' => $permission,
                'route' => $request->route()->getName(),
                'ip' => $request->ip()
            ]);

            // 根據請求類型返回不同回應
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => '權限不足',
                    'message' => $e->getMessage(),
                    'permission' => $permission
                ], 403);
            }

            // 網頁請求重定向到錯誤頁面
            return redirect()->route('error.unauthorized')->with('error', $e->getMessage());
        } catch (\Exception $e) {
            // 記錄其他錯誤
            Log::error('權限中間件錯誤', [
                'user_id' => Auth::id(),
                'permission' => $permission,
                'error' => $e->getMessage()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'error' => '系統錯誤',
                    'message' => '權限檢查時發生錯誤'
                ], 500);
            }

            return redirect()->route('error.server-error');
        }
    }
}
