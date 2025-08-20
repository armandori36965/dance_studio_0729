<?php

namespace Modules\Reporting\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * 報表 Eloquent 模型
 */
class Report extends Model
{
    use HasFactory;

    protected $table = 'reports';

    protected $fillable = [
        'name',
        'type',
        'parameters',
        'status',
        'file_path',
        'generated_by',
        'generated_at',
        'completed_at'
    ];

    protected $casts = [
        'parameters' => 'array',
        'generated_at' => 'datetime',
        'completed_at' => 'datetime'
    ];

    /**
     * 關聯生成者
     */
    public function generatedBy(): BelongsTo
    {
        return $this->belongsTo(\Modules\UserManagement\Infrastructure\Models\User::class, 'generated_by');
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
}
