<?php

namespace Modules\Shared\Domain\Enums;

/**
 * 出勤狀態枚舉
 */
enum AttendanceStatus: string
{
    case PRESENT = 'present';
    case ABSENT = 'absent';
    case LATE = 'late';
    case EXCUSED = 'excused';
    case MAKE_UP = 'make_up';
    
    /**
     * 獲取顯示名稱
     */
    public function getDisplayName(): string
    {
        return match($this) {
            self::PRESENT => '出席',
            self::ABSENT => '缺席',
            self::LATE => '遲到',
            self::EXCUSED => '請假',
            self::MAKE_UP => '補課',
        };
    }
    
    /**
     * 檢查是否為有效出勤
     */
    public function isValidAttendance(): bool
    {
        return in_array($this, [self::PRESENT, self::LATE, self::MAKE_UP]);
    }
    
    /**
     * 檢查是否需要補課
     */
    public function needsMakeUp(): bool
    {
        return in_array($this, [self::ABSENT, self::EXCUSED]);
    }
}
