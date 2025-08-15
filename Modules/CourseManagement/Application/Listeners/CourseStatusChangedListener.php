<?php

namespace Modules\CourseManagement\Application\Listeners;

use Modules\CourseManagement\Domain\Events\CourseStatusChanged;
use Modules\CourseManagement\Domain\Repositories\CourseRepositoryInterface;
use Illuminate\Support\Facades\Log;

/**
 * 課程狀態變更事件監聽器
 */
class CourseStatusChangedListener
{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository
    ) {}

    /**
     * 處理課程狀態變更事件
     */
    public function handle(CourseStatusChanged $event): void
    {
        try {
            // 記錄日誌
            Log::info('課程狀態變更', [
                'course_id' => $event->getCourseId()->value(),
                'old_status' => $event->getOldStatus()->value,
                'new_status' => $event->getNewStatus()->value,
                'occurred_on' => $event->getOccurredOn()->format('Y-m-d H:i:s')
            ]);

            // 獲取課程資訊
            $course = $this->courseRepository->findById($event->getCourseId());
            
            if ($course) {
                Log::info('課程狀態變更詳情', [
                    'course_name' => $course->getName()->value(),
                    'teacher_id' => $course->getTeacherId()->value(),
                    'campus_id' => $course->getCampusId()->value(),
                    'old_status' => $event->getOldStatus()->value,
                    'new_status' => $event->getNewStatus()->value
                ]);

                // 根據狀態變更執行相應業務邏輯
                $this->handleStatusChange($event, $course);
            }

        } catch (\Exception $e) {
            Log::error('處理課程狀態變更事件失敗', [
                'course_id' => $event->getCourseId()->value(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * 處理狀態變更的具體業務邏輯
     */
    private function handleStatusChange(CourseStatusChanged $event, $course): void
    {
        $newStatus = $event->getNewStatus();
        
        switch ($newStatus->value) {
            case 'cancelled':
                Log::info('課程已取消，需要通知相關人員', [
                    'course_id' => $event->getCourseId()->value()
                ]);
                // 這裡可以添加取消課程的業務邏輯
                break;
                
            case 'completed':
                Log::info('課程已完成，需要處理後續流程', [
                    'course_id' => $event->getCourseId()->value()
                ]);
                // 這裡可以添加課程完成的業務邏輯
                break;
                
            case 'active':
                Log::info('課程已啟動，需要發送通知', [
                    'course_id' => $event->getCourseId()->value()
                ]);
                // 這裡可以添加課程啟動的業務邏輯
                break;
        }
    }
}
