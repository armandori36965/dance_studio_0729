<?php

namespace Modules\Shared\Infrastructure\Security;

use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Modules\Shared\Domain\Exceptions\InvalidOperationException;

/**
 * JWT 認證服務
 * 提供 JWT token 生成、驗證和刷新功能
 */
class JwtService
{
    /**
     * 生成 JWT token
     */
    public function generateToken(array $credentials): string
    {
        try {
            if (!$token = JWTAuth::attempt($credentials)) {
                throw new InvalidOperationException('認證失敗：帳號或密碼錯誤');
            }
            return $token;
        } catch (JWTException $e) {
            throw new InvalidOperationException('JWT token 生成失敗');
        }
    }

    /**
     * 驗證 JWT token
     */
    public function validateToken(string $token): bool
    {
        try {
            JWTAuth::setToken($token);
            $user = JWTAuth::authenticate();
            return $user !== null;
        } catch (JWTException $e) {
            return false;
        }
    }

    /**
     * 從 token 獲取使用者
     */
    public function getUserFromToken(string $token)
    {
        try {
            JWTAuth::setToken($token);
            return JWTAuth::authenticate();
        } catch (JWTException $e) {
            throw new InvalidOperationException('無效的 JWT token');
        }
    }

    /**
     * 刷新 JWT token
     */
    public function refreshToken(string $token): string
    {
        try {
            JWTAuth::setToken($token);
            return JWTAuth::refresh();
        } catch (JWTException $e) {
            throw new InvalidOperationException('JWT token 刷新失敗');
        }
    }

    /**
     * 使 JWT token 失效
     */
    public function invalidateToken(string $token): bool
    {
        try {
            JWTAuth::setToken($token);
            return JWTAuth::invalidate();
        } catch (JWTException $e) {
            throw new InvalidOperationException('JWT token 失效失敗');
        }
    }
}
