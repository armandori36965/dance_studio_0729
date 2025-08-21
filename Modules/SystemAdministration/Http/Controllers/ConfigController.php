<?php

namespace Modules\SystemAdministration\Http\Controllers;

use Modules\Shared\Presentation\Controllers\BaseController;
use Modules\SystemAdministration\Application\Commands\UpdateConfigCommand;
use Modules\SystemAdministration\Application\Queries\GetConfigQuery;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\SystemAdministration\Http\Requests\UpdateConfigRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

/**
 * 配置控制器
 */
class ConfigController extends BaseController
{
    public function __construct(
        \Modules\Shared\Application\CommandBus $commandBus,
        \Modules\Shared\Application\QueryBus $queryBus,
        \Modules\Shared\Application\EventBus $eventBus,
        \Modules\Shared\Infrastructure\Security\PermissionService $permissionService
    ) {
        parent::__construct($commandBus, $queryBus, $eventBus, $permissionService);
    }

    /**
     * 顯示配置列表
     */
    public function index(Request $request): View
    {
        $this->checkPermission('system.config.view');

        return view('systemadministration::system.config', [
            'configTypes' => [
                'general' => '一般設定',
                'email' => '郵件設定',
                'security' => '安全設定',
                'backup' => '備份設定',
                'notification' => '通知設定'
            ]
        ]);
    }

    /**
     * 獲取配置值
     */
    public function show(string $key): JsonResponse
    {
        $this->checkPermission('system.config.view');

        try {
            $query = new GetConfigQuery($key);
            $configDTO = $this->queryBus->handle($query);

            if (!$configDTO) {
                return response()->json([
                    'success' => false,
                    'message' => '配置不存在'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $configDTO
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '獲取配置失敗: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 更新配置
     */
    public function update(UpdateConfigRequest $request, string $key): JsonResponse
    {
        $this->checkPermission('system.config.update');

        try {
            $command = new UpdateConfigCommand(
                key: $key,
                value: $request->value,
                updatedBy: new UserId(\Illuminate\Support\Facades\Auth::id())
            );

            $configDTO = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '配置更新成功',
                'data' => $configDTO
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '配置更新失敗: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 獲取所有配置
     */
    public function getAll(Request $request): JsonResponse
    {
        $this->checkPermission('system.config.view');

        try {
            $type = $request->get('type');

            // 這裡應該實現獲取所有配置的查詢
            // 暫時返回空陣列
            $configs = [];

            return response()->json([
                'success' => true,
                'data' => $configs
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '獲取配置列表失敗: ' . $e->getMessage()
            ], 500);
        }
    }
}


