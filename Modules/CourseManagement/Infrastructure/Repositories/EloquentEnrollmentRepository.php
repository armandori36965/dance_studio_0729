<?php

namespace Modules\CourseManagement\Infrastructure\Repositories;

use Modules\CourseManagement\Domain\Repositories\EnrollmentRepositoryInterface;
use Modules\CourseManagement\Domain\Entities\Enrollment;
use Modules\CourseManagement\Domain\ValueObjects\EnrollmentId;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\Shared\Domain\ValueObjects\StudentId;
use Modules\CourseManagement\Infrastructure\Models\Enrollment as EnrollmentModel;

/**
 * 報名資料庫儲存庫實現
 */
class EloquentEnrollmentRepository implements EnrollmentRepositoryInterface
{
    /**
     * 根據 ID 查找報名
     */
    public function findById(EnrollmentId $id): ?Enrollment
    {
        $model = EnrollmentModel::find($id->toString());
        
        if (!$model) {
            return null;
        }
        
        return $this->toEntity($model);
    }

    /**
     * 根據課程 ID 查找所有報名
     */
    public function findByCourseId(CourseId $courseId): array
    {
        $models = EnrollmentModel::where('course_id', $courseId->toString())->get();
        
        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    /**
     * 根據學生 ID 查找所有報名
     */
    public function findByStudentId(StudentId $studentId): array
    {
        $models = EnrollmentModel::where('student_id', $studentId->toString())->get();
        
        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    /**
     * 檢查學生是否已報名課程
     */
    public function isStudentEnrolled(CourseId $courseId, StudentId $studentId): bool
    {
        return EnrollmentModel::where('course_id', $courseId->toString())
            ->where('student_id', $studentId->toString())
            ->exists();
    }

    /**
     * 保存報名
     */
    public function save(Enrollment $enrollment): void
    {
        $model = EnrollmentModel::find($enrollment->getId()->toString());
        
        if (!$model) {
            $model = new EnrollmentModel();
            $model->id = $enrollment->getId()->toString();
        }
        
        $model->course_id = $enrollment->getCourseId()->toString();
        $model->student_id = $enrollment->getStudentId()->toString();
        $model->enrolled_at = $enrollment->getEnrolledAt()->format('Y-m-d H:i:s');
        $model->status = $enrollment->getStatus()->value;
        
        $model->save();
    }

    /**
     * 刪除報名
     */
    public function delete(EnrollmentId $id): void
    {
        EnrollmentModel::where('id', $id->toString())->delete();
    }

    /**
     * 將 Eloquent 模型轉換為領域實體
     */
    private function toEntity(EnrollmentModel $model): Enrollment
    {
        return Enrollment::reconstruct(
            EnrollmentId::fromString($model->id),
            CourseId::fromString($model->course_id),
            StudentId::fromString($model->student_id),
            new \DateTimeImmutable($model->enrolled_at),
            $model->status
        );
    }
}
