<?php

namespace Modules\AttendanceManagement\Application\DTOs;

use Modules\Shared\Application\DTOs\BaseDTO;
use Modules\AttendanceManagement\Domain\Entities\Attendance;
use Modules\AttendanceManagement\Domain\ValueObjects\AttendanceId;
use Carbon\Carbon;

/**
 * 出勤 DTO
 */
class AttendanceDTO extends BaseDTO
{
    public function __construct(
        public readonly AttendanceId $id,
        public readonly int $studentId,
        public readonly int $courseId,
        public readonly Carbon $attendanceDate,
        public readonly string $status,
        public readonly ?Carbon $checkInTime = null,
        public readonly ?Carbon $checkOutTime = null,
        public readonly ?string $notes = null,
        public readonly int $recordedBy,
        public readonly Carbon $createdAt,
        public readonly Carbon $updatedAt
    ) {}

    /**
     * 從實體創建 DTO
     */
    public static function fromEntity(Attendance $attendance): self
    {
        return new self(
            id: new AttendanceId($attendance->id),
            studentId: $attendance->user_id,
            courseId: $attendance->course_id,
            attendanceDate: $attendance->attendance_date,
            status: $attendance->status,
            checkInTime: $attendance->check_in_time,
            checkOutTime: $attendance->check_out_time,
            notes: $attendance->notes,
            recordedBy: $attendance->recorded_by,
            createdAt: $attendance->created_at,
            updatedAt: $attendance->updated_at
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id->value(),
            'student_id' => $this->studentId,
            'course_id' => $this->courseId,
            'attendance_date' => $this->attendanceDate->toDateString(),
            'status' => $this->status,
            'check_in_time' => $this->checkInTime?->toTimeString(),
            'check_out_time' => $this->checkOutTime?->toTimeString(),
            'notes' => $this->notes,
            'recorded_by' => $this->recordedBy,
            'created_at' => $this->createdAt->toISOString(),
            'updated_at' => $this->updatedAt->toISOString(),
        ];
    }

    /**
     * 從陣列創建 DTO
     */
    public static function fromArray(array $data): static
    {
        return new self(
            id: new AttendanceId($data['id']),
            studentId: $data['student_id'],
            courseId: $data['course_id'],
            attendanceDate: Carbon::parse($data['attendance_date']),
            status: $data['status'],
            checkInTime: isset($data['check_in_time']) ? Carbon::parse($data['check_in_time']) : null,
            checkOutTime: isset($data['check_out_time']) ? Carbon::parse($data['check_out_time']) : null,
            notes: $data['notes'] ?? null,
            recordedBy: $data['recorded_by'],
            createdAt: Carbon::parse($data['created_at']),
            updatedAt: Carbon::parse($data['updated_at'])
        );
    }
}
