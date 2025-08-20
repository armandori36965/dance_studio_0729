<?php

namespace Modules\FinancialManagement\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * 發票模型
 */
class Invoice extends Model
{
    protected $table = 'invoices';

    protected $fillable = [
        'payment_id',
        'student_id',
        'amount',
        'currency',
        'invoice_number',
        'status',
        'issue_date',
        'due_date',
        'notes'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'issue_date' => 'date',
        'due_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * 關聯付款
     */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'payment_id');
    }

    /**
     * 關聯學生
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'student_id');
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
            'pending' => '待付款',
            'paid' => '已付款',
            'overdue' => '逾期',
            'cancelled' => '已取消',
            default => '未知'
        };
    }

    /**
     * 檢查是否逾期
     */
    public function isOverdue(): bool
    {
        return $this->due_date < now() && $this->status !== 'paid';
    }

    /**
     * 檢查是否已付款
     */
    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }
}
