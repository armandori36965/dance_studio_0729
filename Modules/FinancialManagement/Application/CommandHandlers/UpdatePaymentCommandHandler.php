<?php

namespace Modules\FinancialManagement\Application\CommandHandlers;

use Modules\FinancialManagement\Application\Commands\UpdatePaymentCommand;
use Modules\FinancialManagement\Domain\Entities\Payment;
use Modules\FinancialManagement\Domain\Repositories\PaymentRepository;
use Modules\FinancialManagement\Domain\Exceptions\PaymentNotFoundException;

/**
 * 更新付款命令處理器
 */
class UpdatePaymentCommandHandler
{
    public function __construct(
        private PaymentRepository $paymentRepository
    ) {}

    public function handle(UpdatePaymentCommand $command): Payment
    {
        // 查找現有的付款
        $payment = $this->paymentRepository->findById($command->paymentId);

        if (!$payment) {
            throw new PaymentNotFoundException('付款不存在');
        }

        // 更新付款資訊
        if ($command->amount !== null) {
            $payment->amount = $command->amount->getValue();
        }

        if ($command->paymentMethod !== null) {
            $payment->payment_method = $command->paymentMethod;
        }

        if ($command->status !== null) {
            $payment->status = $command->status;
        }

        if ($command->transactionId !== null) {
            $payment->transaction_id = $command->transactionId;
        }

        if ($command->notes !== null) {
            $payment->notes = $command->notes;
        }

        // 儲存更新
        $this->paymentRepository->save($payment);

        return $payment;
    }
}
