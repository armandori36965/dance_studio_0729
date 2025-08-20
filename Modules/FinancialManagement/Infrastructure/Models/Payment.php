<?php

namespace Modules\FinancialManagement\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * 付款模型
 */
class Payment extends Model
{
    protected $table = 'payments';

    protected $fillable = [
        'student_id',
        'amount',
        'currency',
        'payment_method',
        'status',
        'description',
        'reference',
        'processed_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'processed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * 關聯學生
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'student_id');
    }

    /**
     * 關聯發票
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'payment_id');
    }

    /**
     * 取得格式化金額
     */
    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->amount, 2) . ' ' . $this->currency;
    }

    /**
     * 取得狀態標籤
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => '待處理',
            'processing' => '處理中',
            'completed' => '已完成',
            'failed' => '失敗',
            'cancelled' => '已取消',
            default => '未知'
        };
    }

    /**
     * 取得付款方式標籤
     */
    public function getPaymentMethodLabelAttribute(): string
    {
        return match($this->payment_method) {
            'cash' => '現金',
            'credit_card' => '信用卡',
            'bank_transfer' => '銀行轉帳',
            'online_payment' => '線上付款',
            default => '未知'
        };
    }
}
