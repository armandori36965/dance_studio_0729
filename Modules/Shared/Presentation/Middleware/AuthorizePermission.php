<?php

namespace Modules\Shared\Presentation\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\Shared\Domain\Exceptions\AuthorizationException;

/**
 * 權限授權中間件
 */
class AuthorizePermission
{
    public function __construct(
        private readonly PermissionService $permissionService
    ) {}

    /**
     * 處理請求
     */
    public function handle(Request $request, Closure $next, string $permission = null, string $role = null)
    {
        try {
            // 檢查是否已認證
            if (!\Illuminate\Support\Facades\Auth::check()) {
                throw new AuthorizationException('請先登入');
            }

            // 檢查權限
            if ($permission && !$this->permissionService->hasPermission($permission)) {
                throw new AuthorizationException("無權執行操作: $permission");
            }

            // 檢查角色
            if ($role && !$this->permissionService->hasRole($role)) {
                throw new AuthorizationException("需要角色: $role");
            }

            return $next($request);

        } catch (AuthorizationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => $e->getMessage()
                ], 403);
            }

            // 重定向到錯誤頁面
            return redirect()->route('error.unauthorized')->with('error', $e->getMessage());
        }
    }
}
