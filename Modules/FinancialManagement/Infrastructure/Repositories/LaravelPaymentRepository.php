<?php

namespace Modules\FinancialManagement\Infrastructure\Repositories;

use Modules\FinancialManagement\Domain\Entities\Payment;
use Modules\FinancialManagement\Domain\Repositories\PaymentRepository;
use Modules\FinancialManagement\Domain\ValueObjects\PaymentId;
use Modules\FinancialManagement\Infrastructure\Models\PaymentModel;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * Laravel 付款儲存庫實作
 */
class LaravelPaymentRepository implements PaymentRepository
{
    public function save(Payment $payment): void
    {
        $model = new PaymentModel();
        $model->fill([
            'user_id' => $payment->getUserId()->value(),
            'course_id' => $payment->course_id ?? null,
            'amount' => $payment->amount,
            'payment_method' => $payment->payment_method,
            'status' => $payment->status,
            'transaction_id' => $payment->transaction_id,
            'notes' => $payment->notes,
            'paid_at' => $payment->paid_at,
            'processed_by' => $payment->processed_by,
        ]);

        $model->save();
    }

    public function findById(PaymentId $paymentId): ?Payment
    {
        $model = PaymentModel::find($paymentId->getValue());

        if (!$model) {
            return null;
        }

        return $this->mapToEntity($model);
    }

    public function findByUserId(UserId $userId): array
    {
        $models = PaymentModel::where('user_id', $userId->value())->get();

        return $models->map(fn($model) => $this->mapToEntity($model))->toArray();
    }

    public function findAll(): array
    {
        $models = PaymentModel::all();

        return $models->map(fn($model) => $this->mapToEntity($model))->toArray();
    }

    public function delete(PaymentId $paymentId): void
    {
        PaymentModel::where('id', $paymentId->getValue())->delete();
    }

    private function mapToEntity(PaymentModel $model): Payment
    {
        $payment = new Payment();
        $payment->id = $model->id;
        $payment->user_id = $model->user_id;
        $payment->course_id = $model->course_id;
        $payment->amount = $model->amount;
        $payment->payment_method = $model->payment_method;
        $payment->status = $model->status;
        $payment->transaction_id = $model->transaction_id;
        $payment->notes = $model->notes;
        $payment->paid_at = $model->paid_at;
        $payment->processed_by = $model->processed_by;

        return $payment;
    }
}
