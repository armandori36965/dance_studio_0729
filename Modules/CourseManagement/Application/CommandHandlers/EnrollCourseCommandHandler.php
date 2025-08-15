<?php

namespace Modules\CourseManagement\Application\CommandHandlers;

use Modules\CourseManagement\Application\Commands\EnrollCourseCommand;
use Modules\CourseManagement\Domain\Repositories\CourseRepositoryInterface;
use Modules\CourseManagement\Domain\Repositories\EnrollmentRepositoryInterface;
use Modules\CourseManagement\Domain\Entities\Enrollment;
use Modules\Shared\Infrastructure\Bus\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\CourseManagement\Domain\Exceptions\CourseNotFoundException;

/**
 * 報名課程命令處理器
 */
class EnrollCourseCommandHandler
{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository,
        private readonly EnrollmentRepositoryInterface $enrollmentRepository,
        private readonly EventBus $eventBus,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(EnrollCourseCommand $command): void
    {
        // 檢查權限
        $this->permissionService->checkPermission('coursemanagement.enroll');

        // 查找課程
        $course = $this->courseRepository->findById($command->courseId);
        if (!$course) {
            throw new CourseNotFoundException($command->courseId);
        }

        // 檢查課程是否可以報名
        if ($course->isFull()) {
            throw new \InvalidArgumentException('課程已滿，無法報名');
        }

        // 檢查學生是否已經報名
        if ($this->enrollmentRepository->isStudentEnrolled($command->courseId, $command->studentId)) {
            throw new \InvalidArgumentException('學生已經報名此課程');
        }

        // 創建報名實體
        $enrollment = Enrollment::create(
            $command->courseId,
            $command->studentId
        );

        // 保存報名
        $this->enrollmentRepository->save($enrollment);

        // 分派事件
        $this->eventBus->dispatch($enrollment->getDomainEvents());
    }
}
