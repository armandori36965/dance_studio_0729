<?php

namespace Modules\UserManagement\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Modules\Shared\Infrastructure\Security\PermissionService;

/**
 * 用戶管理模組中間件
 * 檢查用戶管理相關權限
 */
class UserManagementMiddleware
{
    public function __construct(
        private readonly PermissionService $permissionService
    ) {}

    /**
     * 處理傳入的請求
     */
    public function handle(Request $request, Closure $next, string $permission = null): Response
    {
        // 檢查基本權限
        if (!$this->permissionService->hasPermission('usermanagement.access')) {
            abort(403, __('shared::permissions.messages.permission_denied'));
        }

        // 如果指定了特定權限，檢查該權限
        if ($permission && !$this->permissionService->hasPermission($permission)) {
            abort(403, __('shared::permissions.messages.permission_denied'));
        }

        // 記錄存取日誌
        $this->logAccess($request);

        return $next($request);
    }

    /**
     * 記錄存取日誌
     */
    private function logAccess(Request $request): void
    {
        $user = $request->user();
        $action = $request->route()->getActionName();
        $method = $request->method();
        $url = $request->fullUrl();
        $ip = $request->ip();

        Log::info('User Management Access', [
            'user_id' => $user?->id,
            'user_email' => $user?->email,
            'action' => $action,
            'method' => $method,
            'url' => $url,
            'ip' => $ip,
            'user_agent' => $request->userAgent(),
            'timestamp' => now()->toISOString(),
        ]);
    }
}
