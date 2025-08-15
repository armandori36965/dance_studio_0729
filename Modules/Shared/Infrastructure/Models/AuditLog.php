<?php

namespace Modules\Shared\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

/**
 * 審計日誌模型
 * 用於記錄系統操作和變更
 */
class AuditLog extends Model
{
    use HasFactory;
    
    protected $table = 'audit_logs';

    protected $fillable = [
        'user_id',
        'action',
        'resource_type',
        'resource_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'module',
        'description',
        'metadata',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * 關聯用戶
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\Modules\UserManagement\Infrastructure\Models\User::class);
    }

    /**
     * 記錄審計日誌
     */
    public static function log(
        string $action,
        string $resourceType,
        string $resourceId,
        array $oldValues = [],
        array $newValues = [],
        string $description = '',
        array $metadata = []
    ): self {
        return self::create([
            'user_id' => Auth::check() ? Auth::id() : null,
            'action' => $action,
            'resource_type' => $resourceType,
            'resource_id' => $resourceId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'module' => self::getCurrentModule(),
            'description' => $description,
            'metadata' => $metadata,
        ]);
    }

    /**
     * 記錄創建操作
     */
    public static function logCreate(
        string $resourceType,
        string $resourceId,
        array $values,
        string $description = ''
    ): self {
        return self::log(
            'create',
            $resourceType,
            $resourceId,
            [],
            $values,
            $description
        );
    }

    /**
     * 記錄更新操作
     */
    public static function logUpdate(
        string $resourceType,
        string $resourceId,
        array $oldValues,
        array $newValues,
        string $description = ''
    ): self {
        return self::log(
            'update',
            $resourceType,
            $resourceId,
            $oldValues,
            $newValues,
            $description
        );
    }

    /**
     * 記錄刪除操作
     */
    public static function logDelete(
        string $resourceType,
        string $resourceId,
        array $values,
        string $description = ''
    ): self {
        return self::log(
            'delete',
            $resourceType,
            $resourceId,
            $values,
            [],
            $description
        );
    }

    /**
     * 記錄登入操作
     */
    public static function logLogin(int $userId, array $metadata = []): self
    {
        return self::log(
            'login',
            'user',
            (string) $userId,
            [],
            [],
            '用戶登入',
            $metadata
        );
    }

    /**
     * 記錄登出操作
     */
    public static function logLogout(int $userId): self
    {
        return self::log(
            'logout',
            'user',
            (string) $userId,
            [],
            [],
            '用戶登出'
        );
    }

    /**
     * 記錄權限操作
     */
    public static function logPermission(
        string $action,
        string $permission,
        bool $granted,
        array $metadata = []
    ): self {
        return self::log(
            $action,
            'permission',
            $permission,
            [],
            ['granted' => $granted],
            "權限操作: {$permission}",
            $metadata
        );
    }

    /**
     * 記錄系統操作
     */
    public static function logSystem(
        string $action,
        string $description,
        array $metadata = []
    ): self {
        return self::log(
            $action,
            'system',
            'system',
            [],
            [],
            $description,
            $metadata
        );
    }

    /**
     * 獲取當前模組名稱
     */
    private static function getCurrentModule(): string
    {
        $route = request()->route();
        if (!$route) {
            return 'unknown';
        }

        $action = $route->getActionName();
        if (str_contains($action, 'Modules\\')) {
            $parts = explode('\\', $action);
            foreach ($parts as $part) {
                if (str_contains($part, 'Management')) {
                    return $part;
                }
            }
        }

        return 'unknown';
    }

    /**
     * 範圍：按用戶篩選
     */
    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * 範圍：按操作類型篩選
     */
    public function scopeByAction($query, string $action)
    {
        return $query->where('action', $action);
    }

    /**
     * 範圍：按資源類型篩選
     */
    public function scopeByResourceType($query, string $resourceType)
    {
        return $query->where('resource_type', $resourceType);
    }

    /**
     * 範圍：按模組篩選
     */
    public function scopeByModule($query, string $module)
    {
        return $query->where('module', $module);
    }

    /**
     * 範圍：按日期範圍篩選
     */
    public function scopeByDateRange($query, string $startDate, string $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * 範圍：按 IP 地址篩選
     */
    public function scopeByIpAddress($query, string $ipAddress)
    {
        return $query->where('ip_address', $ipAddress);
    }

    /**
     * 獲取變更摘要
     */
    public function getChangeSummary(): array
    {
        if ($this->action === 'create') {
            return [
                'type' => 'created',
                'changes' => $this->new_values
            ];
        }

        if ($this->action === 'update') {
            $changes = [];
            foreach ($this->new_values as $key => $newValue) {
                $oldValue = $this->old_values[$key] ?? null;
                if ($oldValue !== $newValue) {
                    $changes[$key] = [
                        'from' => $oldValue,
                        'to' => $newValue
                    ];
                }
            }
            return [
                'type' => 'updated',
                'changes' => $changes
            ];
        }

        if ($this->action === 'delete') {
            return [
                'type' => 'deleted',
                'changes' => $this->old_values
            ];
        }

        return [
            'type' => $this->action,
            'changes' => []
        ];
    }

    /**
     * 檢查是否為敏感操作
     */
    public function isSensitiveOperation(): bool
    {
        $sensitiveActions = [
            'delete',
            'permission_grant',
            'permission_revoke',
            'role_assignment',
            'system_config_change',
            'backup',
            'restore'
        ];

        return in_array($this->action, $sensitiveActions);
    }

    /**
     * 獲取操作描述
     */
    public function getActionDescription(): string
    {
        $descriptions = [
            'create' => '創建',
            'update' => '更新',
            'delete' => '刪除',
            'login' => '登入',
            'logout' => '登出',
            'permission_grant' => '授予權限',
            'permission_revoke' => '撤銷權限',
            'role_assignment' => '分配角色',
            'system_config_change' => '系統配置變更',
            'backup' => '備份',
            'restore' => '還原'
        ];

        return $descriptions[$this->action] ?? $this->action;
    }
}
