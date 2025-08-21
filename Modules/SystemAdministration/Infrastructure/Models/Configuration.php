<?php

namespace Modules\SystemAdministration\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * 配置 Eloquent 模型
 */
class Configuration extends Model
{
    use HasFactory;

    protected $table = 'system_configurations';

    protected $fillable = [
        'key',
        'value',
        'type',
        'description',
        'is_encrypted',
        'updated_by',
        'updated_at'
    ];

    protected $casts = [
        'is_encrypted' => 'boolean',
        'updated_at' => 'datetime'
    ];

    /**
     * 關聯更新者
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(\Modules\UserManagement\Infrastructure\Models\User::class, 'updated_by');
    }

    /**
     * 檢查是否加密
     */
    public function isEncrypted(): bool
    {
        return $this->is_encrypted;
    }

    /**
     * 獲取配置值（如果加密則解密）
     */
    public function getDecryptedValue(): string
    {
        if ($this->is_encrypted) {
            // 這裡應該使用 DataEncryptionService 解密
            return $this->value; // 暫時返回原值
        }
        return $this->value;
    }

    /**
     * 設置配置值（如果需要加密則加密）
     */
    public function setEncryptedValue(string $value, bool $encrypt = false): void
    {
        if ($encrypt) {
            // 這裡應該使用 DataEncryptionService 加密
            $this->value = $value; // 暫時直接設置
            $this->is_encrypted = true;
        } else {
            $this->value = $value;
            $this->is_encrypted = false;
        }
    }
}


