<?php

namespace Modules\CourseManagement\Application\CommandHandlers;

use Modules\CourseManagement\Application\Commands\CancelEnrollmentCommand;
use Modules\CourseManagement\Domain\Repositories\CourseRepositoryInterface;
use Modules\CourseManagement\Domain\Repositories\EnrollmentRepositoryInterface;
use Modules\CourseManagement\Domain\ValueObjects\EnrollmentId;
use Modules\Shared\Infrastructure\Bus\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\CourseManagement\Domain\Exceptions\CourseNotFoundException;

/**
 * 取消報名命令處理器
 */
class CancelEnrollmentCommandHandler
{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository,
        private readonly EnrollmentRepositoryInterface $enrollmentRepository,
        private readonly EventBus $eventBus,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(CancelEnrollmentCommand $command): void
    {
        // 檢查權限
        $this->permissionService->checkPermission('coursemanagement.cancel');

        // 查找課程
        $course = $this->courseRepository->findById($command->courseId);
        if (!$course) {
            throw new CourseNotFoundException($command->courseId);
        }

        // 查找報名記錄
        $enrollments = $this->enrollmentRepository->findByCourseId($command->courseId);
        $enrollment = null;
        
        foreach ($enrollments as $enrollmentRecord) {
            if ($enrollmentRecord->getStudentId()->equals($command->studentId)) {
                $enrollment = $enrollmentRecord;
                break;
            }
        }
        
        if (!$enrollment) {
            throw new \InvalidArgumentException('找不到該學生的報名記錄');
        }

        // 取消報名
        $enrollment->cancel();

        // 保存報名
        $this->enrollmentRepository->save($enrollment);

        // 分派事件
        $this->eventBus->dispatch($enrollment->getDomainEvents());
    }
}
