<?php

namespace Modules\UserManagement\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\Shared\Domain\Exceptions\AuthorizationException;

/**
 * 用戶管理權限中間件
 */
class UserPermissionMiddleware
{
    public function __construct(
        private readonly PermissionService $permissionService
    ) {}

    /**
     * 處理傳入的請求
     */
    public function handle(Request $request, Closure $next, string $permission = null): Response
    {
        try {
            // 檢查是否已認證
            if (!\Illuminate\Support\Facades\Auth::check()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'error' => '未認證',
                        'message' => '請先登入系統'
                    ], 401);
                }

                return redirect()->route('login')->with('error', '請先登入系統');
            }

            // 如果有指定權限，檢查權限
            if ($permission) {
                $this->permissionService->checkPermission($permission);
            }

            return $next($request);

        } catch (AuthorizationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => '權限不足',
                    'message' => $e->getMessage()
                ], 403);
            }

            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
