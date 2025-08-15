<?php

namespace Modules\CourseManagement\Domain\Services;

use Modules\CourseManagement\Domain\Entities\Course;
use Modules\CourseManagement\Domain\Repositories\CourseRepositoryInterface;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\CourseManagement\Domain\ValueObjects\Schedule;
use Modules\CourseManagement\Domain\Exceptions\CourseNotFoundException;
use Modules\CourseManagement\Domain\Exceptions\InvalidScheduleException;
use Modules\CourseManagement\Domain\Exceptions\CourseCannotBeScheduledException;
use Modules\Shared\Domain\ValueObjects\TeacherId;
use Modules\Shared\Domain\ValueObjects\CampusId;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 課程排課服務
 * 負責排課衝突檢查和排課邏輯
 */
class CourseSchedulingService
{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository
    ) {}

    /**
     * 為課程安排時間
     */
    public function scheduleCourse(CourseId $courseId, Schedule $schedule): void
    {
        // 查找課程
        $course = $this->courseRepository->findById($courseId);
        if (!$course) {
            throw new CourseNotFoundException($courseId);
        }

        // 檢查課程是否可以排課
        if (!$course->canBeScheduled()) {
            throw new CourseCannotBeScheduledException($courseId);
        }

        // 檢查排課衝突
        if ($this->hasScheduleConflict($schedule, $courseId)) {
            throw new InvalidScheduleException('排課時間與其他課程衝突');
        }

        // 執行排課
        $course->schedule($schedule);
        
        // 保存課程
        $this->courseRepository->save($course);
    }

    /**
     * 檢查排課衝突
     */
    public function hasScheduleConflict(Schedule $schedule, ?CourseId $excludeCourseId = null): bool
    {
        return $this->courseRepository->hasScheduleConflict($schedule, $excludeCourseId);
    }

    /**
     * 檢查教師時間衝突
     */
    public function hasTeacherConflict(TeacherId $teacherId, Schedule $schedule, ?CourseId $excludeCourseId = null): bool
    {
        $teacherCourses = $this->courseRepository->findByTeacherId($teacherId);
        
        foreach ($teacherCourses as $course) {
            if ($excludeCourseId && $course->getId()->equals($excludeCourseId)) {
                continue;
            }
            
            if ($course->getSchedule() && $schedule->conflictsWith($course->getSchedule())) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * 檢查教室時間衝突
     */
    public function hasRoomConflict(string $room, Schedule $schedule, ?CourseId $excludeCourseId = null): bool
    {
        $roomCourses = $this->courseRepository->findByRoomAndTimeRange(
            $room,
            $schedule->getStartTime(),
            $schedule->getEndTime()
        );
        
        foreach ($roomCourses as $course) {
            if ($excludeCourseId && $course->getId()->equals($excludeCourseId)) {
                continue;
            }
            
            if ($course->getSchedule() && $schedule->conflictsWith($course->getSchedule())) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * 獲取教師可用時間
     */
    public function getTeacherAvailableSlots(TeacherId $teacherId, \DateTimeImmutable $date): array
    {
        $teacherCourses = $this->courseRepository->findByTeacherId($teacherId);
        $dayOfWeek = strtolower($date->format('l'));
        
        $busySlots = [];
        foreach ($teacherCourses as $course) {
            if ($course->getSchedule() && strtolower($course->getSchedule()->getDayOfWeek()) === $dayOfWeek) {
                $busySlots[] = [
                    'start' => $course->getSchedule()->getStartTime(),
                    'end' => $course->getSchedule()->getEndTime()
                ];
            }
        }
        
        return $this->calculateAvailableSlots($busySlots);
    }

    /**
     * 獲取教室可用時間
     */
    public function getRoomAvailableSlots(string $room, \DateTimeImmutable $date): array
    {
        $roomCourses = $this->courseRepository->findByRoomAndTimeRange(
            $room,
            $date->setTime(0, 0),
            $date->setTime(23, 59)
        );
        
        $dayOfWeek = strtolower($date->format('l'));
        
        $busySlots = [];
        foreach ($roomCourses as $course) {
            if ($course->getSchedule() && strtolower($course->getSchedule()->getDayOfWeek()) === $dayOfWeek) {
                $busySlots[] = [
                    'start' => $course->getSchedule()->getStartTime(),
                    'end' => $course->getSchedule()->getEndTime()
                ];
            }
        }
        
        return $this->calculateAvailableSlots($busySlots);
    }

    /**
     * 計算可用時間段
     */
    private function calculateAvailableSlots(array $busySlots): array
    {
        // 預設營業時間：9:00-21:00
        $businessHours = [
            'start' => new \DateTimeImmutable('09:00'),
            'end' => new \DateTimeImmutable('21:00')
        ];
        
        $availableSlots = [];
        $currentTime = clone $businessHours['start'];
        
        while ($currentTime < $businessHours['end']) {
            $slotEnd = (clone $currentTime)->modify('+1 hour');
            
            $isAvailable = true;
            foreach ($busySlots as $busySlot) {
                if ($this->timeRangesOverlap(
                    $currentTime, $slotEnd,
                    $busySlot['start'], $busySlot['end']
                )) {
                    $isAvailable = false;
                    break;
                }
            }
            
            if ($isAvailable) {
                $availableSlots[] = [
                    'start' => clone $currentTime,
                    'end' => $slotEnd
                ];
            }
            
            $currentTime = $slotEnd;
        }
        
        return $availableSlots;
    }

    /**
     * 檢查時間範圍是否重疊
     */
    private function timeRangesOverlap(
        \DateTimeImmutable $start1,
        \DateTimeImmutable $end1,
        \DateTimeImmutable $start2,
        \DateTimeImmutable $end2
    ): bool {
        return $start1 < $end2 && $start2 < $end1;
    }

    /**
     * 驗證課程容量
     */
    public function validateCourseCapacity(CourseId $courseId): void
    {
        $course = $this->courseRepository->findById($courseId);
        if (!$course) {
            throw new CourseNotFoundException($courseId);
        }

        $enrollmentCount = $this->courseRepository->getEnrollmentCount($courseId);
        if ($enrollmentCount >= $course->getMaxStudents()) {
            throw new \DomainException("課程已達到最大學生數：{$course->getMaxStudents()}");
        }
    }

    /**
     * 驗證學生資格
     */
    public function validateStudentEligibility(CourseId $courseId, UserId $studentId): void
    {
        $course = $this->courseRepository->findById($courseId);
        if (!$course) {
            throw new CourseNotFoundException($courseId);
        }

        // 檢查學生是否已報名
        if ($this->courseRepository->isStudentEnrolled($courseId, $studentId)) {
            throw new \DomainException("學生已報名此課程");
        }

        // 檢查課程狀態
        if ($course->getStatus()->value !== 'active' && $course->getStatus()->value !== 'scheduled') {
            throw new \DomainException("課程狀態不允許報名");
        }

        // 檢查課程是否已排課
        if (!$course->getSchedule()) {
            throw new \DomainException("課程尚未排課，無法報名");
        }
    }

    /**
     * 驗證付款狀態（需要整合財務模組）
     */
    public function validatePaymentStatus(CourseId $courseId, UserId $studentId): void
    {
        // 這裡需要整合財務模組來檢查付款狀態
        // 暫時返回 true，實際實現時需要調用財務服務
        $course = $this->courseRepository->findById($courseId);
        if (!$course) {
            throw new CourseNotFoundException($courseId);
        }

        // 檢查課程是否為免費課程
        if ($course->getPrice() > 0) {
            // TODO: 調用財務模組檢查付款狀態
            // $paymentStatus = $this->financialService->getPaymentStatus($courseId, $studentId);
            // if ($paymentStatus !== 'paid') {
            //     throw new \DomainException("課程費用尚未支付");
            // }
        }
    }

    /**
     * 綜合驗證（用於報名前的完整檢查）
     */
    public function validateEnrollment(CourseId $courseId, UserId $studentId): void
    {
        // 1. 驗證課程容量
        $this->validateCourseCapacity($courseId);

        // 2. 驗證學生資格
        $this->validateStudentEligibility($courseId, $studentId);

        // 3. 驗證付款狀態
        $this->validatePaymentStatus($courseId, $studentId);
    }
}
