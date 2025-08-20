<?php

namespace Modules\CampusManagement\Http\Controllers;

use Modules\Shared\Presentation\Controllers\BaseController;
use Modules\CampusManagement\Application\Commands\CreateCampusCommand;
use Modules\CampusManagement\Application\Commands\UpdateCampusCommand;
use Modules\CampusManagement\Application\Commands\DeleteCampusCommand;
use Modules\CampusManagement\Application\Commands\ActivateCampusCommand;
use Modules\CampusManagement\Application\Commands\DeactivateCampusCommand;
use Modules\CampusManagement\Application\Queries\GetCampusQuery;
use Modules\CampusManagement\Application\Queries\ListCampusesQuery;
use Modules\CampusManagement\Http\Requests\CreateCampusRequest;
use Modules\CampusManagement\Http\Requests\UpdateCampusRequest;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;
use Modules\CampusManagement\Domain\ValueObjects\CampusName;
use Modules\CampusManagement\Domain\ValueObjects\Address;
use Modules\CampusManagement\Domain\ValueObjects\PhoneNumber;
use Modules\CampusManagement\Domain\ValueObjects\Email;
use Modules\Shared\Application\CommandBus;
use Modules\Shared\Application\QueryBus;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * 校區控制器
 */
class CampusController extends BaseController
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
     * 顯示校區列表
     */
    public function index(Request $request): \Illuminate\View\View
    {
        try {
            $query = new ListCampusesQuery(
                page: $request->get('page', 1),
                perPage: $request->get('per_page', 10),
                status: $request->get('status'),
                includeDeleted: $request->boolean('include_deleted', false)
            );

            $result = $this->queryBus->handle($query);

            return view('campusmanagement::campuses.index', [
                'campuses' => $result['data'],
                'pagination' => [
                    'current_page' => $result['page'],
                    'per_page' => $result['per_page'],
                    'total' => $result['total'],
                    'total_pages' => $result['total_pages']
                ]
            ]);
        } catch (\Modules\Shared\Domain\Exceptions\AuthorizationException $e) {
            abort(403, $e->getMessage());
        } catch (\Exception $e) {
            abort(500, '系統錯誤');
        }
    }

    /**
     * 顯示創建校區表單
     */
    public function create(): \Illuminate\View\View
    {
        return view('campusmanagement::campuses.create', [
            'errors' => new \Illuminate\Support\ViewErrorBag()
        ]);
    }

    /**
     * 儲存新校區
     */
    public function store(CreateCampusRequest $request): JsonResponse
    {
        try {
            $command = new CreateCampusCommand(
                new CampusName($request->name),
                new Address($request->address),
                new PhoneNumber($request->phone),
                new Email($request->email),
                $request->description
            );

            $campusDTO = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '校區創建成功',
                'data' => $campusDTO
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * 顯示校區詳情
     */
    public function show(string $id): \Illuminate\View\View
    {
        try {
            $query = new GetCampusQuery(new CampusId($id));
            $campusDTO = $this->queryBus->handle($query);

            return view('campusmanagement::campuses.show', [
                'campus' => $campusDTO
            ]);
        } catch (\Modules\CampusManagement\Domain\Exceptions\CampusNotFoundException $e) {
            abort(404, '校區不存在');
        } catch (\Modules\Shared\Domain\Exceptions\AuthorizationException $e) {
            abort(403, $e->getMessage());
        } catch (\Exception $e) {
            abort(500, '系統錯誤');
        }
    }

    /**
     * 顯示編輯校區表單
     */
    public function edit(string $id): \Illuminate\View\View
    {
        try {
            $query = new GetCampusQuery(new CampusId($id));
            $campusDTO = $this->queryBus->handle($query);

            return view('campusmanagement::campuses.edit', [
                'campus' => $campusDTO,
                'errors' => new \Illuminate\Support\ViewErrorBag()
            ]);
        } catch (\Modules\CampusManagement\Domain\Exceptions\CampusNotFoundException $e) {
            abort(404, '校區不存在');
        } catch (\Modules\Shared\Domain\Exceptions\AuthorizationException $e) {
            abort(403, $e->getMessage());
        } catch (\Exception $e) {
            abort(500, '系統錯誤');
        }
    }

    /**
     * 更新校區
     */
    public function update(UpdateCampusRequest $request, string $id): JsonResponse
    {
        try {
            $command = new UpdateCampusCommand(
                new CampusId($id),
                new CampusName($request->name),
                new Address($request->address),
                new PhoneNumber($request->phone),
                new Email($request->email),
                $request->description
            );

            $campusDTO = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '校區更新成功',
                'data' => $campusDTO
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * 刪除校區
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $command = new DeleteCampusCommand(new CampusId($id));
            $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '校區刪除成功'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * 啟用校區
     */
    public function activate(string $id): JsonResponse
    {
        try {
            $command = new ActivateCampusCommand(new CampusId($id));
            $campusDTO = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '校區啟用成功',
                'data' => $campusDTO
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * 停用校區
     */
    public function deactivate(string $id): JsonResponse
    {
        try {
            $command = new DeactivateCampusCommand(new CampusId($id));
            $campusDTO = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '校區停用成功',
                'data' => $campusDTO
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}
