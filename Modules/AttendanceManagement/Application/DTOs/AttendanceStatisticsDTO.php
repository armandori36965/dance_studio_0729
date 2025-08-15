<?php

namespace Modules\AttendanceManagement\Application\DTOs;

use Carbon\Carbon;

/**
 * 出勤統計資料傳輸物件
 */
class AttendanceStatisticsDTO
{
    public function __construct(
        public readonly int $totalRecords,
        public readonly int $presentCount,
        public readonly int $absentCount,
        public readonly int $lateCount,
        public readonly int $excusedCount,
        public readonly float $attendanceRate,
        public readonly array $dailyStatistics,
        public readonly array $courseStatistics,
        public readonly array $studentStatistics,
        public readonly Carbon $startDate,
        public readonly Carbon $endDate
    ) {}

    /**
     * 從陣列建立 DTO
     */
    public static function fromArray(array $data): self
    {
        return new self(
            totalRecords: $data['total_records'] ?? 0,
            presentCount: $data['present_count'] ?? 0,
            absentCount: $data['absent_count'] ?? 0,
            lateCount: $data['late_count'] ?? 0,
            excusedCount: $data['excused_count'] ?? 0,
            attendanceRate: $data['attendance_rate'] ?? 0.0,
            dailyStatistics: $data['daily_statistics'] ?? [],
            courseStatistics: $data['course_statistics'] ?? [],
            studentStatistics: $data['student_statistics'] ?? [],
            startDate: Carbon::parse($data['start_date'] ?? now()->subMonth()),
            endDate: Carbon::parse($data['end_date'] ?? now())
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'total_records' => $this->totalRecords,
            'present_count' => $this->presentCount,
            'absent_count' => $this->absentCount,
            'late_count' => $this->lateCount,
            'excused_count' => $this->excusedCount,
            'attendance_rate' => $this->attendanceRate,
            'daily_statistics' => $this->dailyStatistics,
            'course_statistics' => $this->courseStatistics,
            'student_statistics' => $this->studentStatistics,
            'start_date' => $this->startDate->toDateString(),
            'end_date' => $this->endDate->toDateString()
        ];
    }

    /**
     * 取得出勤率百分比
     */
    public function getAttendanceRatePercentage(): float
    {
        return round($this->attendanceRate * 100, 2);
    }

    /**
     * 取得缺席率百分比
     */
    public function getAbsentRatePercentage(): float
    {
        if ($this->totalRecords === 0) {
            return 0.0;
        }
        return round(($this->absentCount / $this->totalRecords) * 100, 2);
    }

    /**
     * 取得遲到率百分比
     */
    public function getLateRatePercentage(): float
    {
        if ($this->totalRecords === 0) {
            return 0.0;
        }
        return round(($this->lateCount / $this->totalRecords) * 100, 2);
    }
}
