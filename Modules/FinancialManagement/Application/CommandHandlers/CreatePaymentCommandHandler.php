<?php

namespace Modules\FinancialManagement\Application\CommandHandlers;

use Modules\FinancialManagement\Application\Commands\CreatePaymentCommand;
use Modules\FinancialManagement\Domain\Entities\Payment;
use Modules\FinancialManagement\Domain\Repositories\PaymentRepository;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 建立付款命令處理器
 */
class CreatePaymentCommandHandler
{
    public function __construct(
        private PaymentRepository $paymentRepository
    ) {}

    public function handle(CreatePaymentCommand $command): Payment
    {
        // 建立新的付款實體
        $payment = new Payment();
        $payment->user_id = $command->userId->value();
        $payment->course_id = $command->courseId;
        $payment->amount = $command->amount->getValue();
        $payment->payment_method = $command->paymentMethod;
        $payment->status = 'pending';
        $payment->transaction_id = $command->transactionId;
        $payment->notes = $command->notes;
        $payment->processed_by = 1; // 暫時設為預設值

        // 儲存到資料庫
        $this->paymentRepository->save($payment);

        return $payment;
    }
}
