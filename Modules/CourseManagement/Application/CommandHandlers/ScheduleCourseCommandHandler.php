<?php

namespace Modules\CourseManagement\Application\CommandHandlers;

use Modules\CourseManagement\Application\Commands\ScheduleCourseCommand;
use Modules\CourseManagement\Domain\Repositories\CourseRepositoryInterface;
use Modules\CourseManagement\Domain\Services\CourseSchedulingService;
use Modules\CourseManagement\Application\DTOs\CourseDTO;
use Modules\Shared\Infrastructure\Bus\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;

/**
 * 排課命令處理器
 */
class ScheduleCourseCommandHandler
{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository,
        private readonly CourseSchedulingService $schedulingService,
        private readonly EventBus $eventBus,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(ScheduleCourseCommand $command): CourseDTO
    {
        // 檢查權限
        $this->permissionService->checkPermission('coursemanagement.schedule');

        // 使用排課服務進行排課
        $this->schedulingService->scheduleCourse($command->courseId, $command->schedule);

        // 獲取更新後的課程
        $course = $this->courseRepository->findById($command->courseId);
        if (!$course) {
            throw new \RuntimeException('課程未找到');
        }

        // 分派事件
        $this->eventBus->dispatch($course->getDomainEvents());

        return CourseDTO::fromEntity($course);
    }
}
