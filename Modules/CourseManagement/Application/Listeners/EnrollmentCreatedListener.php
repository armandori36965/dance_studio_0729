<?php

namespace Modules\CourseManagement\Application\Listeners;

use Modules\CourseManagement\Domain\Events\EnrollmentCreated;
use Modules\CourseManagement\Domain\Repositories\CourseRepositoryInterface;
use Illuminate\Support\Facades\Log;

/**
 * 報名創建事件監聽器
 */
class EnrollmentCreatedListener
{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository
    ) {}

    /**
     * 處理報名創建事件
     */
    public function handle(EnrollmentCreated $event): void
    {
        try {
            // 記錄日誌
            Log::info('學生報名課程', [
                'enrollment_id' => $event->getEnrollmentId()->value(),
                'course_id' => $event->getCourseId()->value(),
                'student_id' => $event->getStudentId()->value(),
                'occurred_on' => $event->getOccurredOn()->format('Y-m-d H:i:s')
            ]);

            // 獲取課程資訊
            $course = $this->courseRepository->findById($event->getCourseId());
            
            if ($course) {
                Log::info('課程報名詳情', [
                    'course_name' => $course->getName()->value(),
                    'teacher_id' => $course->getTeacherId()->value(),
                    'max_students' => $course->getMaxStudents()
                ]);
            }

        } catch (\Exception $e) {
            Log::error('處理報名創建事件失敗', [
                'enrollment_id' => $event->getEnrollmentId()->value(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}
