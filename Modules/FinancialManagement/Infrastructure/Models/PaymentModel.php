<?php

namespace Modules\FinancialManagement\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * 付款 Eloquent 模型
 */
class PaymentModel extends Model
{
    protected $table = 'payments';

    protected $fillable = [
        'user_id',
        'course_id',
        'amount',
        'payment_method',
        'status',
        'transaction_id',
        'notes',
        'paid_at',
        'processed_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    /**
     * 付款人關聯
     */
    public function payer(): BelongsTo
    {
        return $this->belongsTo(\Modules\UserManagement\Infrastructure\Models\User::class, 'user_id');
    }

    /**
     * 課程關聯
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(\Modules\CourseManagement\Infrastructure\Models\CourseModel::class, 'course_id');
    }

    /**
     * 處理人員關聯
     */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(\Modules\UserManagement\Infrastructure\Models\User::class, 'processed_by');
    }
}
