<?php

namespace Modules\FinancialManagement\Http\Controllers;

use Modules\Shared\Presentation\Controllers\BaseController;
use Modules\FinancialManagement\Application\Commands\CreatePaymentCommand;
use Modules\FinancialManagement\Application\Commands\UpdatePaymentCommand;
use Modules\FinancialManagement\Application\Commands\DeletePaymentCommand;
use Modules\FinancialManagement\Application\Queries\GetPaymentsQuery;
use Modules\FinancialManagement\Http\Requests\CreatePaymentRequest;
use Modules\FinancialManagement\Http\Requests\UpdatePaymentRequest;
use Modules\Shared\Application\CommandBus;
use Modules\Shared\Application\QueryBus;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * 付款控制器
 */
class PaymentController extends BaseController
{
    public function __construct(
        CommandBus $commandBus,
        QueryBus $queryBus,
        EventBus $eventBus,
        PermissionService $permissionService
    ) {
        parent::__construct($commandBus, $queryBus, $eventBus, $permissionService);
    }

    /**
     * 顯示付款列表
     */
    public function index(Request $request): JsonResponse
    {
        $query = new GetPaymentsQuery(
            userId: $request->get('user_id') ? new \Modules\Shared\Domain\ValueObjects\UserId($request->get('user_id')) : null,
            status: $request->get('status'),
            paymentMethod: $request->get('payment_method'),
            page: $request->get('page', 1),
            perPage: $request->get('per_page', 15)
        );

        $payments = $this->queryBus->dispatch($query);

        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }

    /**
     * 建立新付款
     */
    public function store(CreatePaymentRequest $request): JsonResponse
    {
        $command = new CreatePaymentCommand(
            userId: new \Modules\Shared\Domain\ValueObjects\UserId($request->user_id),
            courseId: $request->course_id,
            amount: new \Modules\FinancialManagement\Domain\ValueObjects\Amount($request->amount),
            paymentMethod: $request->payment_method,
            transactionId: $request->transaction_id,
            notes: $request->notes
        );

        $payment = $this->commandBus->dispatch($command);

        return response()->json([
            'success' => true,
            'message' => '付款建立成功',
            'data' => $payment
        ], 201);
    }

    /**
     * 顯示付款詳情
     */
    public function show(int $id): JsonResponse
    {
        $query = new \Modules\FinancialManagement\Application\Queries\GetPaymentQuery(
            new \Modules\FinancialManagement\Domain\ValueObjects\PaymentId($id)
        );

        $payment = $this->queryBus->dispatch($query);

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => '付款不存在'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $payment
        ]);
    }

    /**
     * 更新付款
     */
    public function update(UpdatePaymentRequest $request, int $id): JsonResponse
    {
        $command = new UpdatePaymentCommand(
            paymentId: new \Modules\FinancialManagement\Domain\ValueObjects\PaymentId($id),
            amount: $request->has('amount') ? new \Modules\FinancialManagement\Domain\ValueObjects\Amount($request->amount) : null,
            paymentMethod: $request->payment_method,
            status: $request->status,
            transactionId: $request->transaction_id,
            notes: $request->notes
        );

        $payment = $this->commandBus->dispatch($command);

        return response()->json([
            'success' => true,
            'message' => '付款更新成功',
            'data' => $payment
        ]);
    }

    /**
     * 刪除付款
     */
    public function destroy(int $id): JsonResponse
    {
        $command = new DeletePaymentCommand(
            new \Modules\FinancialManagement\Domain\ValueObjects\PaymentId($id)
        );

        $this->commandBus->dispatch($command);

        return response()->json([
            'success' => true,
            'message' => '付款刪除成功'
        ]);
    }
}
