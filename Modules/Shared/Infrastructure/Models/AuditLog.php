<?php

namespace Modules\Shared\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * 審計日誌模型
 * 用於記錄系統操作和活動
 */
class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'level',
        'type',
        'message',
        'user_id',
        'context',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'context' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * 關聯使用者
     */
    public function user()
    {
        return $this->belongsTo(\Modules\UserManagement\Infrastructure\Models\User::class);
    }

    /**
     * 範圍：按等級篩選
     */
    public function scopeByLevel($query, string $level)
    {
        return $query->where('level', $level);
    }

    /**
     * 範圍：按類型篩選
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * 範圍：按使用者篩選
     */
    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * 範圍：按日期範圍篩選
     */
    public function scopeByDateRange($query, string $startDate, string $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }
}
