<?php

namespace Modules\FinancialManagement\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * 付款資源
 */
class PaymentResource extends JsonResource
{
    /**
     * 轉換資源為陣列
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student_id' => $this->student_id,
            'student_name' => $this->student->name ?? '未知學生',
            'amount' => $this->amount,
            'currency' => $this->currency,
            'formatted_amount' => $this->formatted_amount,
            'payment_method' => $this->payment_method,
            'payment_method_label' => $this->payment_method_label,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'description' => $this->description,
            'reference' => $this->reference,
            'processed_at' => $this->processed_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),

            // 關聯資料
            'student' => [
                'id' => $this->student->id ?? null,
                'name' => $this->student->name ?? null,
                'email' => $this->student->email ?? null,
            ],

            'invoice' => $this->whenLoaded('invoice', function () {
                return [
                    'id' => $this->invoice->id ?? null,
                    'invoice_number' => $this->invoice->invoice_number ?? null,
                    'status' => $this->invoice->status ?? null,
                ];
            }),
        ];
    }
}
