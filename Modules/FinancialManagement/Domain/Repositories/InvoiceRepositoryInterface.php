<?php

namespace Modules\FinancialManagement\Domain\Repositories;

use Modules\FinancialManagement\Domain\Entities\Invoice;
use Modules\FinancialManagement\Domain\ValueObjects\PaymentId;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 發票儲存庫介面
 */
interface InvoiceRepositoryInterface
{
    /**
     * 根據ID查找發票
     */
    public function findById(int $invoiceId): ?Invoice;

    /**
     * 根據付款ID查找發票
     */
    public function findByPaymentId(PaymentId $paymentId): ?Invoice;

    /**
     * 根據學生ID查找發票
     */
    public function findByStudentId(UserId $studentId): array;

    /**
     * 根據發票號碼查找發票
     */
    public function findByInvoiceNumber(string $invoiceNumber): ?Invoice;

    /**
     * 儲存發票
     */
    public function save(Invoice $invoice): void;

    /**
     * 刪除發票
     */
    public function delete(int $invoiceId): void;

    /**
     * 查找所有發票
     */
    public function findAll(): array;

    /**
     * 根據狀態查找發票
     */
    public function findByStatus(string $status): array;

    /**
     * 查找逾期發票
     */
    public function findOverdueInvoices(): array;

    /**
     * 查找待付款發票
     */
    public function findPendingInvoices(): array;

    /**
     * 查找已付款發票
     */
    public function findPaidInvoices(): array;
}
