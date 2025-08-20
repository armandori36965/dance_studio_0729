<?php

namespace Modules\FinancialManagement\Domain\Repositories;

use Modules\FinancialManagement\Domain\Entities\Payment;
use Modules\FinancialManagement\Domain\ValueObjects\PaymentId;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 付款儲存庫介面
 */
interface PaymentRepositoryInterface
{
    /**
     * 根據ID查找付款
     */
    public function findById(PaymentId $paymentId): ?Payment;

    /**
     * 根據學生ID查找付款
     */
    public function findByStudentId(UserId $studentId): array;

    /**
     * 儲存付款
     */
    public function save(Payment $payment): void;

    /**
     * 刪除付款
     */
    public function delete(PaymentId $paymentId): void;

    /**
     * 查找所有付款
     */
    public function findAll(): array;

    /**
     * 根據狀態查找付款
     */
    public function findByStatus(string $status): array;

    /**
     * 查找待處理的付款
     */
    public function findPendingPayments(): array;

    /**
     * 查找已完成的付款
     */
    public function findCompletedPayments(): array;
}
