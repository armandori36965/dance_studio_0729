<?php

namespace Modules\Shared\Presentation\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as LaravelController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Modules\Shared\Infrastructure\Bus\CommandBus;
use Modules\Shared\Application\QueryBus;
use Modules\Shared\Infrastructure\Bus\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;

/**
 * 共享基礎控制器
 * 
 * 提供所有模組控制器共用的基礎功能：
 * - 授權檢查
 * - 請求驗證
 * - CQRS 總線注入
 * - 統一回應格式
 * - 錯誤處理
 */
abstract class BaseController extends LaravelController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * 命令總線 - 用於處理寫入操作
     */
    protected CommandBus $commandBus;

    /**
     * 查詢總線 - 用於處理讀取操作
     */
    protected QueryBus $queryBus;

    /**
     * 事件總線 - 用於處理領域事件
     */
    protected EventBus $eventBus;

    /**
     * 權限服務 - 用於權限檢查
     */
    protected PermissionService $permissionService;

    /**
     * 建構函數
     */
    public function __construct(
        CommandBus $commandBus,
        QueryBus $queryBus,
        EventBus $eventBus,
        PermissionService $permissionService
    ) {
        $this->commandBus = $commandBus;
        $this->queryBus = $queryBus;
        $this->eventBus = $eventBus;
        $this->permissionService = $permissionService;
    }

    /**
     * 成功回應
     */
    protected function successResponse(
        mixed $data = null,
        string $message = '操作成功',
        int $statusCode = 200
    ): JsonResponse {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }

    /**
     * 錯誤回應
     */
    protected function errorResponse(
        string $message = '操作失敗',
        mixed $errors = null,
        int $statusCode = 400
    ): JsonResponse {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'errors' => $errors
        ], $statusCode);
    }

    /**
     * 驗證失敗回應
     */
    protected function validationErrorResponse(
        array $errors,
        string $message = '驗證失敗'
    ): JsonResponse {
        return $this->errorResponse($message, $errors, 422);
    }

    /**
     * 未授權回應
     */
    protected function unauthorizedResponse(
        string $message = '未授權訪問'
    ): JsonResponse {
        return $this->errorResponse($message, null, 401);
    }

    /**
     * 禁止訪問回應
     */
    protected function forbiddenResponse(
        string $message = '禁止訪問'
    ): JsonResponse {
        return $this->errorResponse($message, null, 403);
    }

    /**
     * 資源不存在回應
     */
    protected function notFoundResponse(
        string $message = '資源不存在'
    ): JsonResponse {
        return $this->errorResponse($message, null, 404);
    }

    /**
     * 重定向回應
     */
    protected function redirectResponse(
        string $route,
        string $message = '操作成功',
        string $type = 'success'
    ): RedirectResponse {
        return redirect()->route($route)->with($type, $message);
    }

    /**
     * 返回上一頁
     */
    protected function backResponse(
        string $message = '操作成功',
        string $type = 'success'
    ): RedirectResponse {
        return redirect()->back()->with($type, $message);
    }

    /**
     * 處理異常
     */
    protected function handleException(\Exception $e): JsonResponse
    {
        // 記錄錯誤
        Log::error('控制器異常', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ]);

        // 根據異常類型返回適當的回應
        if ($e instanceof \Illuminate\Validation\ValidationException) {
            return $this->validationErrorResponse($e->errors());
        }

        if ($e instanceof \Illuminate\Auth\Access\AuthorizationException) {
            return $this->forbiddenResponse($e->getMessage());
        }

        if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
            return $this->notFoundResponse('資源不存在');
        }

        // 預設錯誤回應
        return $this->errorResponse(
            config('app.debug') ? $e->getMessage() : '系統錯誤',
            null,
            500
        );
    }

    /**
     * 檢查權限
     */
    protected function checkPermission(string $permission): bool
    {
        return $this->permissionService->hasPermission($permission);
    }

    /**
     * 檢查角色
     */
    protected function checkRole(string $role): bool
    {
        return $this->permissionService->hasRole($role);
    }
}
