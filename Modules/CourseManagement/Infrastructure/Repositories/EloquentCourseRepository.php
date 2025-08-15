<?php

namespace Modules\CourseManagement\Infrastructure\Repositories;

use Modules\CourseManagement\Domain\Repositories\CourseRepositoryInterface;
use Modules\CourseManagement\Domain\Entities\Course;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\CourseManagement\Domain\ValueObjects\CourseName;
use Modules\CourseManagement\Infrastructure\Models\CourseModel;
use Modules\CourseManagement\Domain\Exceptions\CourseNotFoundException;

/**
 * Eloquent課程倉儲實現
 */
class EloquentCourseRepository implements CourseRepositoryInterface
{
    public function findById(CourseId $id): ?Course
    {
        $model = CourseModel::find($id->toString());
        
        if (!$model) {
            return null;
        }

        return $this->toEntity($model);
    }

    public function findByName(CourseName $name): ?Course
    {
        $model = CourseModel::where('name', $name->value())->first();
        
        if (!$model) {
            return null;
        }

        return $this->toEntity($model);
    }

    public function save(Course $course): void
    {
        $data = [
            'id' => $course->getId()->toString(),
            'name' => $course->getName()->value(),
            'description' => $course->getDescription(),
            'teacher_id' => $course->getTeacherId()->value(),
            'campus_id' => $course->getCampusId()->value(),
            'max_students' => $course->getMaxStudents(),
            'price' => $course->getPrice(),
            'duration_minutes' => $course->getDurationMinutes(),
            'level' => $course->getLevel(),
            'status' => $course->getStatus()->value,
            'schedule' => $course->getSchedule()?->toArray(),
            'created_at' => $course->getCreatedAt(),
            'updated_at' => $course->getUpdatedAt()
        ];

        CourseModel::updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }

    public function delete(CourseId $id): void
    {
        $model = CourseModel::find($id->toString());
        
        if (!$model) {
            throw new CourseNotFoundException($id);
        }

        $model->delete();
    }

    public function findByTeacherId(int $teacherId): array
    {
        $models = CourseModel::where('teacher_id', $teacherId)->get();
        
        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    public function findByCampusId(int $campusId): array
    {
        $models = CourseModel::where('campus_id', $campusId)->get();
        
        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    public function findByStatus(string $status): array
    {
        $models = CourseModel::where('status', $status)->get();
        
        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    public function findAll(): array
    {
        $models = CourseModel::all();
        
        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    public function findWithSchedule(): array
    {
        $models = CourseModel::whereNotNull('schedule')->get();
        
        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    /**
     * 將Eloquent模型轉換為領域實體
     */
    private function toEntity(CourseModel $model): Course
    {
        // 這裡需要根據Course實體的構造方法來實現轉換
        // 由於Course實體是聚合根，需要從資料庫重建實體
        // 簡化實現，實際應該有更複雜的重建邏輯
        
        return Course::reconstruct(
            CourseId::fromString($model->id),
            CourseName::fromString($model->name),
            $model->description,
            $model->teacher_id,
            $model->campus_id,
            $model->max_students,
            $model->price,
            $model->duration_minutes,
            $model->level,
            $model->status,
            $model->schedule ? json_decode($model->schedule, true) : null,
            $model->created_at,
            $model->updated_at
        );
    }
}
