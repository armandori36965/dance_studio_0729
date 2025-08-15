<?php

namespace Modules\Shared\Domain\Exceptions;

/**
 * 授權異常
 * 當使用者沒有權限執行某個操作時拋出
 */
class AuthorizationException extends DomainException
{
    public function __construct(
        string $message = '無權執行此操作',
        string $errorCode = 'AUTHORIZATION_FAILED',
        array $details = [],
        int $statusCode = 403
    ) {
        parent::__construct($message, $errorCode, $details, $statusCode);
    }

    /**
     * 創建權限不足異常
     */
    public static function insufficientPermission(string $permission, array $context = []): self
    {
        return new self(
            "權限不足：{$permission}",
            'INSUFFICIENT_PERMISSION',
            array_merge($context, ['permission' => $permission]),
            403
        );
    }

    /**
     * 創建角色不足異常
     */
    public static function insufficientRole(string $role, array $context = []): self
    {
        return new self(
            "需要角色：{$role}",
            'INSUFFICIENT_ROLE',
            array_merge($context, ['role' => $role]),
            403
        );
    }

    /**
     * 創建校區權限不足異常
     */
    public static function insufficientCampusPermission(string $campusId, array $context = []): self
    {
        return new self(
            "無權訪問校區：{$campusId}",
            'INSUFFICIENT_CAMPUS_PERMISSION',
            array_merge($context, ['campus_id' => $campusId]),
            403
        );
    }

    /**
     * 創建資源訪問權限不足異常
     */
    public static function insufficientResourcePermission(string $resource, string $action, array $context = []): self
    {
        return new self(
            "無權對資源 {$resource} 執行 {$action} 操作",
            'INSUFFICIENT_RESOURCE_PERMISSION',
            array_merge($context, [
                'resource' => $resource,
                'action' => $action
            ]),
            403
        );
    }
}
