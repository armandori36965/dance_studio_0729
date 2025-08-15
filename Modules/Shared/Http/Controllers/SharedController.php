<?php

namespace Modules\Shared\Http\Controllers;

use Modules\Shared\Presentation\Controllers\BaseController;
use Modules\UserManagement\Infrastructure\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Modules\Shared\Application\Queries\GetDashboardStatsQuery;
use Modules\Shared\Infrastructure\Bus\CommandBus;
use Modules\Shared\Infrastructure\Bus\QueryBus;
use Modules\Shared\Infrastructure\Bus\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;

class SharedController extends BaseController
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
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('shared::index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('shared::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        return redirect()->back();
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('shared::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('shared::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    /**
     * 取得儀表板統計資料
     */
    public function dashboardStats(Request $request): JsonResponse
    {
        $query = new GetDashboardStatsQuery(
            startDate: $request->get('start_date'),
            endDate: $request->get('end_date')
        );

        $stats = $this->queryBus->handle($query);

        return response()->json([
            'status' => 'success',
            'data' => $stats
        ]);
    }

    /**
     * 健康檢查
     */
    public function healthCheck(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => '系統運行正常',
        ]);
    }

    /**
     * 測試權限檢查
     */
    public function testPermission(string $permission): JsonResponse
    {
        /** @var \Modules\UserManagement\Infrastructure\Models\User|null $user */
        $user = \Illuminate\Support\Facades\Auth::user();
        
        if ($user && $user->hasPermission($permission)) {
            return response()->json([
                'success' => true,
                'message' => '權限檢查通過'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => '權限不足：' . $permission
        ], 403);
    }

    /**
     * 測試角色檢查
     */
    public function testRole(string $role): JsonResponse
    {
        /** @var \Modules\UserManagement\Infrastructure\Models\User|null $user */
        $user = \Illuminate\Support\Facades\Auth::user();
        
        if ($user && $user->hasRole($role)) {
            return response()->json([
                'success' => true,
                'message' => '角色檢查通過'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => '需要角色：' . $role
        ], 403);
    }
}
