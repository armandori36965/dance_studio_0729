<?php

namespace Modules\CourseManagement\Application\CommandHandlers;

use Modules\CourseManagement\Application\Commands\UpdateCourseCommand;
use Modules\CourseManagement\Domain\Repositories\CourseRepositoryInterface;
use Modules\CourseManagement\Application\DTOs\CourseDTO;
use Modules\Shared\Infrastructure\Bus\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\CourseManagement\Domain\Exceptions\CourseNotFoundException;

/**
 * 更新課程命令處理器
 */
class UpdateCourseCommandHandler
{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository,
        private readonly EventBus $eventBus,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(UpdateCourseCommand $command): CourseDTO
    {
        // 檢查權限
        $this->permissionService->checkPermission('coursemanagement.update');

        // 查找課程
        $course = $this->courseRepository->findById($command->courseId);
        if (!$course) {
            throw new CourseNotFoundException($command->courseId);
        }

        // 更新課程
        $course->update(
            $command->name,
            $command->description,
            $command->teacherId,
            $command->campusId,
            $command->maxStudents,
            $command->price,
            $command->durationMinutes,
            $command->level
        );

        // 保存課程
        $this->courseRepository->save($course);

        // 分派事件
        $this->eventBus->dispatch($course->getDomainEvents());

        return CourseDTO::fromEntity($course);
    }
}
