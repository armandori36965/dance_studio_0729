<?php

namespace Modules\CourseManagement\Application\CommandHandlers;

use Modules\CourseManagement\Application\Commands\DeleteCourseCommand;
use Modules\CourseManagement\Domain\Repositories\CourseRepositoryInterface;
use Modules\Shared\Infrastructure\Bus\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\CourseManagement\Domain\Exceptions\CourseNotFoundException;

/**
 * 刪除課程命令處理器
 */
class DeleteCourseCommandHandler
{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository,
        private readonly EventBus $eventBus,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(DeleteCourseCommand $command): void
    {
        // 檢查權限
        $this->permissionService->checkPermission('coursemanagement.delete');

        // 查找課程
        $course = $this->courseRepository->findById($command->courseId);
        if (!$course) {
            throw new CourseNotFoundException($command->courseId);
        }

        // 刪除課程
        $course->delete();

        // 保存課程
        $this->courseRepository->save($course);

        // 分派事件
        $this->eventBus->dispatch($course->getDomainEvents());
    }
}
