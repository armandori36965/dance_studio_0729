<?php

namespace Modules\Shared\Infrastructure\Security;

use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Modules\Shared\Domain\Exceptions\DomainException;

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
                throw new DomainException('認證失敗：帳號或密碼錯誤', 'AUTH_FAILED', [], 401);
            }
            return $token;
        } catch (JWTException $e) {
            throw new DomainException('JWT token 生成失敗', 'JWT_GENERATION_FAILED', [], 500);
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
            throw new DomainException('無效的 JWT token', 'INVALID_TOKEN', [], 401);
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
            throw new DomainException('JWT token 刷新失敗', 'JWT_REFRESH_FAILED', [], 401);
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
            throw new DomainException('JWT token 失效失敗', 'JWT_INVALIDATE_FAILED', [], 500);
        }
    }

    /**
     * 獲取當前使用者的 token
     */
    public function getCurrentToken(): ?string
    {
        try {
            return JWTAuth::getToken();
        } catch (JWTException $e) {
            return null;
        }
    }

    /**
     * 獲取 token 的過期時間
     */
    public function getTokenExpiration(string $token): int
    {
        try {
            JWTAuth::setToken($token);
            $payload = JWTAuth::getPayload();
            return $payload['exp'];
        } catch (JWTException $e) {
            throw new DomainException('無法獲取 token 過期時間', 'TOKEN_EXPIRATION_ERROR', [], 500);
        }
    }
}
