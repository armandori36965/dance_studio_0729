<?php

namespace Modules\Reporting\Http\Controllers;

use Modules\Shared\Presentation\Controllers\BaseController;
use Modules\Reporting\Application\Commands\GenerateReportCommand;
use Modules\Reporting\Application\Queries\GetReportQuery;
use Modules\Reporting\Domain\ValueObjects\ReportId;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\Reporting\Http\Requests\GenerateReportRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

/**
 * 報表控制器
 */
class ReportController extends BaseController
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
     * 顯示報表列表
     */
    public function index(Request $request): View
    {
        $this->checkPermission('reporting.view');

        return view('reporting::reports.index', [
            'reports' => [],
            'reportTypes' => [
                'course' => '課程報表',
                'attendance' => '考勤報表',
                'financial' => '財務報表',
                'user' => '用戶報表'
            ]
        ]);
    }

    /**
     * 顯示生成報表頁面
     */
    public function create(): View
    {
        $this->checkPermission('reporting.create');

        return view('reporting::reports.generate', [
            'reportTypes' => [
                'course' => '課程報表',
                'attendance' => '考勤報表',
                'financial' => '財務報表',
                'user' => '用戶報表'
            ]
        ]);
    }

    /**
     * 生成報表
     */
    public function store(GenerateReportRequest $request): JsonResponse
    {
        $this->checkPermission('reporting.create');

        try {
            $command = new GenerateReportCommand(
                reportId: ReportId::generate(),
                name: $request->name,
                type: $request->type,
                parameters: $request->parameters ?? [],
                generatedBy: new UserId(\Illuminate\Support\Facades\Auth::id())
            );

            $reportDTO = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '報表生成請求已提交',
                'data' => $reportDTO
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '報表生成失敗: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 顯示報表詳情
     */
    public function show(int $id): JsonResponse
    {
        $this->checkPermission('reporting.view');

        try {
            $query = new GetReportQuery(new ReportId($id));
            $reportDTO = $this->queryBus->handle($query);

            if (!$reportDTO) {
                return response()->json([
                    'success' => false,
                    'message' => '報表不存在'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $reportDTO
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '獲取報表失敗: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 下載報表
     */
    public function download(int $id): JsonResponse
    {
        $this->checkPermission('reporting.download');

        try {
            $query = new GetReportQuery(new ReportId($id));
            $reportDTO = $this->queryBus->handle($query);

            if (!$reportDTO) {
                return response()->json([
                    'success' => false,
                    'message' => '報表不存在'
                ], 404);
            }

            if (!$reportDTO->isCompleted()) {
                return response()->json([
                    'success' => false,
                    'message' => '報表尚未完成生成'
                ], 400);
            }

            // 這裡應該返回檔案下載響應
            return response()->json([
                'success' => true,
                'message' => '報表下載成功',
                'download_url' => '/reports/' . $id . '/download'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '下載報表失敗: ' . $e->getMessage()
            ], 500);
        }
    }
}
