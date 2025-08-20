<?php

namespace Modules\FinancialManagement\Application\Queries;

use Modules\Shared\Application\Query;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 取得付款列表查詢
 */
class GetPaymentsQuery implements Query
{
    public function __construct(
        public readonly ?UserId $userId = null,
        public readonly ?string $status = null,
        public readonly ?string $paymentMethod = null,
        public readonly int $page = 1,
        public readonly int $perPage = 15
    ) {}
}
