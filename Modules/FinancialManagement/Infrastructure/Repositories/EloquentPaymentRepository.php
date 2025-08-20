<?php

namespace Modules\FinancialManagement\Infrastructure\Repositories;

use Modules\FinancialManagement\Domain\Repositories\PaymentRepositoryInterface;
use Modules\FinancialManagement\Domain\Entities\Payment;
use Modules\FinancialManagement\Domain\ValueObjects\PaymentId;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\FinancialManagement\Infrastructure\Models\Payment as PaymentModel;

/**
 * Eloquent付款儲存庫
 */
class EloquentPaymentRepository implements PaymentRepositoryInterface
{
    public function findById(PaymentId $paymentId): ?Payment
    {
        $model = PaymentModel::find($paymentId->getValue());

        if (!$model) {
            return null;
        }

        return $this->mapToEntity($model);
    }

    public function findByStudentId(UserId $studentId): array
    {
        $models = PaymentModel::where('student_id', $studentId->getValue())->get();

        return $models->map(fn($model) => $this->mapToEntity($model))->toArray();
    }

    public function save(Payment $payment): void
    {
        $data = [
            'student_id' => $payment->getStudentId()->getValue(),
            'amount' => $payment->getAmount()->getValue(),
            'currency' => $payment->getAmount()->getCurrency(),
            'payment_method' => $payment->getPaymentMethod(),
            'status' => $payment->getStatus(),
            'description' => $payment->getDescription(),
            'reference' => $payment->getReference(),
            'processed_at' => $payment->getProcessedAt()->format('Y-m-d H:i:s'),
        ];

        if ($payment->getId()) {
            PaymentModel::where('id', $payment->getId())->update($data);
        } else {
            PaymentModel::create($data);
        }
    }

    public function delete(PaymentId $paymentId): void
    {
        PaymentModel::where('id', $paymentId->getValue())->delete();
    }

    public function findAll(): array
    {
        $models = PaymentModel::all();

        return $models->map(fn($model) => $this->mapToEntity($model))->toArray();
    }

    public function findByStatus(string $status): array
    {
        $models = PaymentModel::where('status', $status)->get();

        return $models->map(fn($model) => $this->mapToEntity($model))->toArray();
    }

    public function findPendingPayments(): array
    {
        return $this->findByStatus('pending');
    }

    public function findCompletedPayments(): array
    {
        return $this->findByStatus('completed');
    }

    private function mapToEntity(PaymentModel $model): Payment
    {
        // 這裡需要根據實際的Payment實體建構函數來映射
        // 暫時返回null，實際實現時需要完整映射
        return null;
    }
}
