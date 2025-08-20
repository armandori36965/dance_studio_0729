<?php

namespace Modules\FinancialManagement\Http\Controllers;

use Modules\Shared\Presentation\Controllers\BaseController;
use Modules\FinancialManagement\Application\Commands\ProcessPaymentCommand;
use Modules\FinancialManagement\Application\Commands\GenerateInvoiceCommand;
use Modules\FinancialManagement\Application\Queries\GetPaymentQuery;
use Modules\FinancialManagement\Http\Requests\ProcessPaymentRequest;
use Modules\FinancialManagement\Domain\ValueObjects\PaymentId;
use Modules\FinancialManagement\Domain\ValueObjects\Amount;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\Shared\Application\CommandBus;
use Modules\Shared\Application\QueryBus;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use DateTime;

/**
 * 財務控制器
 */
class FinancialController extends BaseController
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
     * 顯示財務管理首頁
     */
    public function index(Request $request): \Illuminate\View\View
    {
        return view('financialmanagement::financial.index', [
            'errors' => new \Illuminate\Support\ViewErrorBag()
        ]);
    }

    /**
     * 顯示付款處理頁面
     */
    public function payment(): \Illuminate\View\View
    {
        return view('financialmanagement::financial.payment', [
            'errors' => new \Illuminate\Support\ViewErrorBag()
        ]);
    }

    /**
     * 處理付款
     */
    public function processPayment(ProcessPaymentRequest $request): JsonResponse
    {
        try {
            $command = new ProcessPaymentCommand(
                new UserId($request->student_id),
                new Amount($request->amount, $request->currency ?? 'TWD'),
                $request->payment_method,
                $request->description,
                $request->reference
            );

            $paymentDTO = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '付款處理成功',
                'data' => $paymentDTO
            ]);

        } catch (\Modules\Shared\Domain\Exceptions\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        } catch (\Modules\Shared\Domain\Exceptions\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 403);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '系統錯誤'
            ], 500);
        }
    }

    /**
     * 生成發票
     */
    public function generateInvoice(Request $request): JsonResponse
    {
        try {
            $command = new GenerateInvoiceCommand(
                new UserId($request->student_id),
                new Amount($request->amount, $request->currency ?? 'TWD'),
                $request->description,
                new DateTime($request->due_date),
                $request->notes
            );

            $invoiceDTO = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '發票生成成功',
                'data' => $invoiceDTO
            ]);

        } catch (\Modules\Shared\Domain\Exceptions\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        } catch (\Modules\Shared\Domain\Exceptions\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 403);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '系統錯誤'
            ], 500);
        }
    }

    /**
     * 顯示付款詳情
     */
    public function showPayment(int $id): \Illuminate\View\View
    {
        try {
            $query = new GetPaymentQuery(new PaymentId($id));
            $payment = $this->queryBus->handle($query);

            return view('financialmanagement::financial.show_payment', [
                'payment' => $payment
            ]);
        } catch (\Modules\FinancialManagement\Domain\Exceptions\PaymentNotFoundException $e) {
            abort(404, $e->getMessage());
        } catch (\Modules\Shared\Domain\Exceptions\AuthorizationException $e) {
            abort(403, $e->getMessage());
        } catch (\Exception $e) {
            abort(500, '系統錯誤');
        }
    }
}
