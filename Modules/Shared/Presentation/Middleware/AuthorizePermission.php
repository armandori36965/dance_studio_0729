<?php

namespace Modules\Shared\Presentation\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\Shared\Domain\Exceptions\DomainException;

/**
 * 權限中介軟體
 * 用於檢查用戶權限
 */
class AuthorizePermission
{
    public function __construct(
        private readonly PermissionService $permissionService
    ) {}

    /**
     * 處理傳入請求
     */
    public function handle(Request $request, Closure $next, string $permission = null, string $campusId = null): mixed
    {
        try {
            $user = $request->user();
            
            if (!$user) {
                return $this->forbiddenResponse('用戶未認證');
            }

            // 檢查權限
            if ($permission && !$this->permissionService->hasPermission($permission)) {
                $this->logPermissionDenied($user, $permission, $request);
                return $this->forbiddenResponse("缺少權限: {$permission}");
            }

            // 檢查校區權限
            if ($campusId && !$this->permissionService->hasCampusPermission($campusId)) {
                $this->logCampusAccessDenied($user, $campusId, $request);
                return $this->forbiddenResponse("無權訪問校區: {$campusId}");
            }

            // 記錄權限檢查成功
            $this->logPermissionGranted($user, $permission, $campusId, $request);

            return $next($request);

        } catch (DomainException $e) {
            return $this->forbiddenResponse($e->getMessage());
        } catch (\Exception $e) {
            Log::error('權限檢查失敗', [
                'error' => $e->getMessage(),
                'request_url' => $request->fullUrl(),
                'user_id' => $user->id ?? null
            ]);

            return $this->forbiddenResponse('權限檢查失敗');
        }
    }

    /**
     * 返回禁止回應
     */
    private function forbiddenResponse(string $message): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'error_code' => 'FORBIDDEN'
        ], 403);
    }

    /**
     * 記錄權限被拒絕
     */
    private function logPermissionDenied($user, string $permission, Request $request): void
    {
        Log::warning('權限被拒絕', [
            'user_id' => $user->id,
            'email' => $user->email,
            'permission' => $permission,
            'request_url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);
    }

    /**
     * 記錄校區訪問被拒絕
     */
    private function logCampusAccessDenied($user, string $campusId, Request $request): void
    {
        Log::warning('校區訪問被拒絕', [
            'user_id' => $user->id,
            'email' => $user->email,
            'campus_id' => $campusId,
            'request_url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);
    }

    /**
     * 記錄權限檢查成功
     */
    private function logPermissionGranted($user, ?string $permission, ?string $campusId, Request $request): void
    {
        Log::info('權限檢查成功', [
            'user_id' => $user->id,
            'email' => $user->email,
            'permission' => $permission,
            'campus_id' => $campusId,
            'request_url' => $request->fullUrl(),
            'ip' => $request->ip()
        ]);
    }

    /**
     * 檢查是否為超級管理員
     */
    private function isSuperAdmin($user): bool
    {
        return $this->permissionService->hasRole('super_admin');
    }

    /**
     * 檢查是否為管理員
     */
    private function isAdmin($user): bool
    {
        return $this->permissionService->hasRole('admin') || $this->isSuperAdmin($user);
    }

    /**
     * 檢查是否為教師
     */
    private function isTeacher($user): bool
    {
        return $this->permissionService->hasRole('teacher');
    }

    /**
     * 檢查是否為學生
     */
    private function isStudent($user): bool
    {
        return $this->permissionService->hasRole('student');
    }
}
