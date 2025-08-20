<?php

namespace Modules\Shared\Presentation\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Shared\Infrastructure\Security\JwtService;
use Modules\Shared\Domain\Exceptions\AuthorizationException;

/**
 * JWT 認證中間件
 */
class AuthenticateJwt
{
    public function __construct(
        private readonly JwtService $jwtService
    ) {}

    /**
     * 處理請求
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            $token = $this->extractToken($request);

            if (!$token) {
                throw new AuthorizationException('缺少 JWT token');
            }

            if (!$this->jwtService->validateToken($token)) {
                throw new AuthorizationException('無效的 JWT token');
            }

            $user = $this->jwtService->getUserFromToken($token);

            if (!$user) {
                throw new AuthorizationException('無法獲取使用者資訊');
            }

            // 設定認證使用者
            \Illuminate\Support\Facades\Auth::setUser($user);

            return $next($request);

        } catch (AuthorizationException $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 401);
        } catch (\Exception $e) {
            return response()->json([
                'error' => '認證失敗'
            ], 401);
        }
    }

    /**
     * 從請求中提取 token
     */
    private function extractToken(Request $request): ?string
    {
        // 從 Authorization header 提取
        $authHeader = $request->header('Authorization');
        if ($authHeader && str_starts_with($authHeader, 'Bearer ')) {
            return substr($authHeader, 7);
        }

        // 從 query parameter 提取
        if ($request->has('token')) {
            return $request->get('token');
        }

        // 從 cookie 提取
        if ($request->hasCookie('jwt_token')) {
            return $request->cookie('jwt_token');
        }

        return null;
    }
}
