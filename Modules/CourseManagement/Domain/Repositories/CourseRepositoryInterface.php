<?php

namespace Modules\CourseManagement\Domain\Repositories;

use Modules\CourseManagement\Domain\Entities\Course;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\CourseManagement\Domain\ValueObjects\CourseName;
use Modules\Shared\Domain\ValueObjects\TeacherId;
use Modules\Shared\Domain\ValueObjects\CampusId;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\CourseManagement\Domain\ValueObjects\Schedule;

/**
 * 課程倉儲介面
 */
interface CourseRepositoryInterface
{
    /**
     * 根據ID查找課程
     */
    public function findById(CourseId $id): ?Course;

    /**
     * 根據名稱查找課程
     */
    public function findByName(CourseName $name): ?Course;

    /**
     * 保存課程
     */
    public function save(Course $course): void;

    /**
     * 刪除課程
     */
    public function delete(CourseId $id): void;

    /**
     * 根據教師ID查找課程列表
     */
    public function findByTeacherId(TeacherId $teacherId): array;

    /**
     * 根據教師ID和條件查找課程列表
     */
    public function findByTeacherIdWithFilters(
        TeacherId $teacherId,
        ?string $status = null,
        ?string $level = null,
        int $perPage = 15
    ): array;

    /**
     * 根據校區ID查找課程列表
     */
    public function findByCampusId(CampusId $campusId): array;

    /**
     * 根據狀態查找課程列表
     */
    public function findByStatus(string $status): array;

    /**
     * 查找所有課程
     */
    public function findAll(): array;

    /**
     * 分頁查找課程
     */
    public function findPaginated(int $page, int $perPage, array $filters = []): array;

    /**
     * 檢查排課衝突
     */
    public function hasScheduleConflict(Schedule $schedule, ?CourseId $excludeCourseId = null): bool;

    /**
     * 根據教師ID和時間範圍查找課程
     */
    public function findByTeacherAndTimeRange(TeacherId $teacherId, \DateTimeImmutable $startTime, \DateTimeImmutable $endTime): array;

    /**
     * 根據教室和時間範圍查找課程
     */
    public function findByRoomAndTimeRange(string $room, \DateTimeImmutable $startTime, \DateTimeImmutable $endTime): array;

    /**
     * 獲取課程的報名人數
     */
    public function getEnrollmentCount(CourseId $courseId): int;

    /**
     * 檢查學生是否已報名課程
     */
    public function isStudentEnrolled(CourseId $courseId, UserId $studentId): bool;
}
