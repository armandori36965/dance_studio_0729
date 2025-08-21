<?php

namespace Modules\SystemAdministration\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * 備份 Eloquent 模型
 */
class Backup extends Model
{
    use HasFactory;

    protected $table = 'system_backups';

    protected $fillable = [
        'id',
        'name',
        'type',
        'file_path',
        'file_size',
        'status',
        'created_by',
        'created_at',
        'completed_at'
    ];

    protected $casts = [
        'file_size' => 'integer',
        'created_at' => 'datetime',
        'completed_at' => 'datetime'
    ];

    /**
     * 關聯創建者
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(\Modules\UserManagement\Infrastructure\Models\User::class, 'created_by');
    }

    /**
     * 檢查是否已完成
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * 檢查是否失敗
     */
    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    /**
     * 檢查是否處理中
     */
    public function isProcessing(): bool
    {
        return $this->status === 'processing';
    }

    /**
     * 檢查是否待處理
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * 獲取檔案大小的可讀格式
     */
    public function getFormattedFileSize(): string
    {
        if ($this->file_size === 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $size = $this->file_size;
        $unit = 0;

        while ($size >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }

        return round($size, 2) . ' ' . $units[$unit];
    }
}


