<?php

namespace Modules\CourseManagement\Domain\Repositories;

use Modules\CourseManagement\Domain\Entities\Enrollment;
use Modules\CourseManagement\Domain\ValueObjects\EnrollmentId;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 報名儲存庫介面
 */
interface EnrollmentRepositoryInterface
{
    /**
     * 根據ID查找報名
     */
    public function findById(EnrollmentId $id): ?Enrollment;

    /**
     * 根據課程ID查找所有報名
     */
    public function findByCourseId(CourseId $courseId): array;

    /**
     * 根據學生ID查找所有報名
     */
    public function findByStudentId(UserId $studentId): array;

    /**
     * 檢查學生是否已報名課程
     */
    public function isStudentEnrolled(CourseId $courseId, UserId $studentId): bool;

    /**
     * 獲取課程的報名人數
     */
    public function getEnrollmentCount(CourseId $courseId): int;

    /**
     * 保存報名
     */
    public function save(Enrollment $enrollment): void;

    /**
     * 根據條件查找報名
     */
    public function findByCriteria(
        ?CourseId $courseId = null,
        ?UserId $studentId = null,
        ?string $status = null,
        int $perPage = 15
    ): array;

    /**
     * 刪除報名
     */
    public function delete(EnrollmentId $id): void;
}
