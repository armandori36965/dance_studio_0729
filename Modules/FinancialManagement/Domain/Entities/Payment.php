<?php

namespace Modules\FinancialManagement\Domain\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * Payment 實體
 */
class Payment extends Model
{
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
    public function payer()
    {
        return $this->belongsTo(\Modules\Shared\Domain\Entities\User::class, 'user_id');
    }

    /**
     * 課程關聯
     */
    public function course()
    {
        return $this->belongsTo(\Modules\CourseManagement\Domain\Entities\Course::class);
    }

    /**
     * 處理人員關聯
     */
    public function processor()
    {
        return $this->belongsTo(\Modules\Shared\Domain\Entities\User::class, 'processed_by');
    }

    /**
     * 取得付款人 ID 值物件
     */
    public function getUserId(): UserId
    {
        return new UserId($this->user_id);
    }
}
