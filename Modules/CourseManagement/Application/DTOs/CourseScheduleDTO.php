<?php

namespace Modules\CourseManagement\Application\DTOs;

use Modules\Shared\Application\DTOs\BaseDTO;
use Modules\CourseManagement\Domain\ValueObjects\Schedule;

/**
 * 課程排課 DTO
 * 用於課程排課操作的資料傳輸
 */
class CourseScheduleDTO extends BaseDTO
{
    public function __construct(
        public readonly string $courseId,
        public readonly string $startTime,
        public readonly string $endTime,
        public readonly string $dayOfWeek,
        public readonly string $room,
        public readonly ?string $notes = null
    ) {}

    /**
     * 從陣列創建 DTO
     */
    public static function fromArray(array $data): static
    {
        return new static(
            courseId: $data['course_id'],
            startTime: $data['start_time'],
            endTime: $data['end_time'],
            dayOfWeek: $data['day_of_week'],
            room: $data['room'],
            notes: $data['notes'] ?? null
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'course_id' => $this->courseId,
            'start_time' => $this->startTime,
            'end_time' => $this->endTime,
            'day_of_week' => $this->dayOfWeek,
            'room' => $this->room,
            'notes' => $this->notes
        ];
    }

    /**
     * 驗證 DTO 資料
     */
    public function validate(): array
    {
        $errors = [];

        if (empty($this->courseId)) {
            $errors['course_id'] = '課程ID不能為空';
        }

        if (empty($this->startTime)) {
            $errors['start_time'] = '開始時間不能為空';
        }

        if (empty($this->endTime)) {
            $errors['end_time'] = '結束時間不能為空';
        }

        if (empty($this->dayOfWeek)) {
            $errors['day_of_week'] = '星期不能為空';
        }

        if (empty($this->room)) {
            $errors['room'] = '教室不能為空';
        }

        // 檢查時間格式
        if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $this->startTime)) {
            $errors['start_time'] = '開始時間格式不正確';
        }

        if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $this->endTime)) {
            $errors['end_time'] = '結束時間格式不正確';
        }

        // 檢查時間邏輯
        if (strtotime($this->startTime) >= strtotime($this->endTime)) {
            $errors['time_logic'] = '開始時間必須早於結束時間';
        }

        // 檢查星期格式
        $validDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        if (!in_array(strtolower($this->dayOfWeek), $validDays)) {
            $errors['day_of_week'] = '星期格式不正確';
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

    /**
     * 獲取課程時長（分鐘）
     */
    public function getDurationMinutes(): int
    {
        $start = strtotime($this->startTime);
        $end = strtotime($this->endTime);
        return (int) (($end - $start) / 60);
    }

    /**
     * 檢查是否為有效的工作日
     */
    public function isWeekday(): bool
    {
        $weekdays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
        return in_array(strtolower($this->dayOfWeek), $weekdays);
    }
}
