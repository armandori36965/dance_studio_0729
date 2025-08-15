<?php

namespace Modules\CourseManagement\Application\DTOs;

use Modules\Shared\Application\DTOs\BaseDTO;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;

/**
 * 更新課程 DTO
 * 用於課程更新操作的資料傳輸
 */
class UpdateCourseDTO extends BaseDTO
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly ?string $description,
        public readonly int $teacherId,
        public readonly string $campusId,
        public readonly int $maxStudents,
        public readonly float $price,
        public readonly int $durationMinutes,
        public readonly string $level
    ) {}

    /**
     * 從陣列創建 DTO
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id: $data['id'],
            name: $data['name'],
            description: $data['description'] ?? null,
            teacherId: $data['teacher_id'],
            campusId: $data['campus_id'],
            maxStudents: $data['max_students'],
            price: $data['price'],
            durationMinutes: $data['duration_minutes'],
            level: $data['level']
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'teacher_id' => $this->teacherId,
            'campus_id' => $this->campusId,
            'max_students' => $this->maxStudents,
            'price' => $this->price,
            'duration_minutes' => $this->durationMinutes,
            'level' => $this->level
        ];
    }

    /**
     * 驗證 DTO 資料
     */
    public function validate(): array
    {
        $errors = [];

        if (empty($this->id)) {
            $errors['id'] = '課程ID不能為空';
        }

        if (empty($this->name)) {
            $errors['name'] = '課程名稱不能為空';
        }

        if (strlen($this->name) > 100) {
            $errors['name'] = '課程名稱不能超過100個字符';
        }

        if ($this->maxStudents <= 0 || $this->maxStudents > 100) {
            $errors['max_students'] = '課程容量必須在 1-100 人之間';
        }

        if ($this->durationMinutes <= 0 || $this->durationMinutes > 480) {
            $errors['duration_minutes'] = '課程時長必須在 1-480 分鐘之間';
        }

        if ($this->price < 0) {
            $errors['price'] = '課程價格不能為負數';
        }

        if (!in_array($this->level, ['beginner', 'intermediate', 'advanced'])) {
            $errors['level'] = '課程等級必須是 beginner、intermediate 或 advanced';
        }

        return $errors;
    }

    /**
     * 檢查是否有驗證錯誤
     */
    public function hasErrors(): bool
    {
        return !empty($this->validate());
    }
}
