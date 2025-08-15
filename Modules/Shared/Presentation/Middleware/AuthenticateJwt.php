<?php

namespace Modules\Shared\Presentation\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Modules\Shared\Infrastructure\Security\JwtService;
use Modules\Shared\Domain\Exceptions\DomainException;

/**
 * JWT 認證中介軟體
 * 用於保護 API 路由
 */
class AuthenticateJwt
{
    public function __construct(
        private readonly JwtService $jwtService
    ) {}

    /**
     * 處理傳入請求
     */
    public function handle(Request $request, Closure $next): mixed
    {
        try {
            // 檢查是否有 Authorization header
            $token = $this->extractToken($request);
            
            if (!$token) {
                return $this->unauthorizedResponse('缺少認證令牌');
            }

            // 驗證 JWT 令牌
            if (!$this->jwtService->validateToken($token)) {
                return $this->unauthorizedResponse('無效的認證令牌');
            }

            // 獲取用戶資訊
            $user = $this->jwtService->getUserFromToken($token);
            
            if (!$user) {
                return $this->unauthorizedResponse('用戶不存在');
            }

            // 檢查用戶狀態
            if (!$user->isActive()) {
                return $this->unauthorizedResponse('用戶帳戶已停用');
            }

            // 將用戶資訊設定到請求中
            $request->setUserResolver(function () use ($user) {
                return $user;
            });

            // 記錄認證成功
            $this->logAuthenticationSuccess($user, $request);

            return $next($request);

        } catch (DomainException $e) {
            return $this->unauthorizedResponse($e->getMessage());
        } catch (\Exception $e) {
            // 記錄錯誤
            Log::error('JWT 認證失敗', [
                'error' => $e->getMessage(),
                'request_url' => $request->fullUrl(),
                'ip' => $request->ip()
            ]);

            return $this->unauthorizedResponse('認證失敗');
        }
    }

    /**
     * 從請求中提取 JWT 令牌
     */
    private function extractToken(Request $request): ?string
    {
        // 從 Authorization header 提取
        $authHeader = $request->header('Authorization');
        if ($authHeader && preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return $matches[1];
        }

        // 從查詢參數提取
        $token = $request->query('token');
        if ($token) {
            return $token;
        }

        // 從 Cookie 提取
        $token = $request->cookie('jwt_token');
        if ($token) {
            return $token;
        }

        return null;
    }

    /**
     * 返回未授權回應
     */
    private function unauthorizedResponse(string $message): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'error_code' => 'UNAUTHORIZED'
        ], 401);
    }

    /**
     * 記錄認證成功
     */
    private function logAuthenticationSuccess($user, Request $request): void
    {
        Log::info('JWT 認證成功', [
            'user_id' => $user->id,
            'email' => $user->email,
            'request_url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);
    }

    /**
     * 檢查是否為公開路由
     */
    private function isPublicRoute(Request $request): bool
    {
        $publicRoutes = [
            'api/auth/login',
            'api/auth/register',
            'api/auth/refresh',
            'api/health',
        ];

        return in_array($request->path(), $publicRoutes);
    }

    /**
     * 檢查是否為管理員路由
     */
    private function isAdminRoute(Request $request): bool
    {
        return str_starts_with($request->path(), 'api/admin');
    }

    /**
     * 檢查用戶是否有管理員權限
     */
    private function hasAdminPermission($user): bool
    {
        // 這裡應該檢查用戶是否有管理員角色或權限
        // 暫時簡化實現
        return $user->hasRole('admin') || $user->hasRole('super_admin');
    }
}
