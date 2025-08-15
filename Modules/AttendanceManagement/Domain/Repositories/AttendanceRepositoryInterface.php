<?php

namespace Modules\AttendanceManagement\Domain\Repositories;

use Modules\AttendanceManagement\Domain\Entities\Attendance;
use Modules\AttendanceManagement\Domain\ValueObjects\AttendanceId;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Carbon\Carbon;

/**
 * 出勤儲存庫介面
 */
interface AttendanceRepositoryInterface
{
    /**
     * 根據 ID 查找出勤記錄
     */
    public function findById(AttendanceId $id): ?Attendance;

    /**
     * 儲存出勤記錄
     */
    public function save(Attendance $attendance): void;

    /**
     * 刪除出勤記錄
     */
    public function delete(Attendance $attendance): void;

    /**
     * 根據學生和課程查找出勤記錄
     */
    public function findByStudentAndCourse(
        UserId $studentId,
        CourseId $courseId,
        Carbon $date
    ): ?Attendance;

    /**
     * 分頁查詢出勤記錄
     */
    public function findPaginated(
        int $page = 1,
        int $perPage = 15,
        array $filters = []
    ): array;

    /**
     * 根據課程和日期查找所有出勤記錄
     */
    public function findByCourseAndDate(
        CourseId $courseId,
        Carbon $date
    ): array;

    /**
     * 根據學生查找出勤記錄
     */
    public function findByStudent(
        UserId $studentId,
        ?Carbon $startDate = null,
        ?Carbon $endDate = null
    ): array;

    /**
     * 獲取出勤統計資料
     */
    public function getStatistics(
        ?CourseId $courseId = null,
        ?UserId $studentId = null,
        ?Carbon $startDate = null,
        ?Carbon $endDate = null
    ): array;

    /**
     * 獲取詳細出勤資料
     */
    public function getDetailedData(
        ?CourseId $courseId = null,
        ?UserId $studentId = null,
        ?Carbon $startDate = null,
        ?Carbon $endDate = null,
        string $groupBy = 'course'
    ): array;
}
