<?php

namespace Modules\FinancialManagement\Application\QueryHandlers;

use Modules\FinancialManagement\Application\Queries\GetPaymentsQuery;
use Modules\FinancialManagement\Domain\Repositories\PaymentRepository;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * 取得付款列表查詢處理器
 */
class GetPaymentsQueryHandler
{
    public function __construct(
        private PaymentRepository $paymentRepository
    ) {}

    public function handle(GetPaymentsQuery $query): LengthAwarePaginator
    {
        // 這裡應該實作分頁邏輯
        // 暫時返回空的分頁結果
        return new LengthAwarePaginator(
            [],
            0,
            $query->perPage,
            $query->page
        );
    }
}
