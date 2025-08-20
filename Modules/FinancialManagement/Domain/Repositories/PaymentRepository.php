<?php

namespace Modules\FinancialManagement\Domain\Repositories;

use Modules\FinancialManagement\Domain\Entities\Payment;
use Modules\FinancialManagement\Domain\ValueObjects\PaymentId;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 付款儲存庫介面
 */
interface PaymentRepository
{
    /**
     * 儲存付款
     */
    public function save(Payment $payment): void;

    /**
     * 根據 ID 查找付款
     */
    public function findById(PaymentId $paymentId): ?Payment;

    /**
     * 根據用戶 ID 查找付款
     */
    public function findByUserId(UserId $userId): array;

    /**
     * 取得所有付款
     */
    public function findAll(): array;

    /**
     * 刪除付款
     */
    public function delete(PaymentId $paymentId): void;
}
