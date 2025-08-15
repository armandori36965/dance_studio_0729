<?php

namespace Modules\AttendanceManagement\Domain\Events;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\AttendanceManagement\Domain\ValueObjects\AttendanceId;
use Modules\AttendanceManagement\Domain\ValueObjects\AttendanceStatus;
use Modules\Shared\Domain\ValueObjects\UserId;
use Carbon\Carbon;

/**
 * 出勤記錄更新事件
 */
class AttendanceUpdated extends DomainEvent
{
    public function __construct(
        private readonly AttendanceId $attendanceId,
        private readonly AttendanceStatus $oldStatus,
        private readonly AttendanceStatus $newStatus,
        private readonly ?Carbon $checkInTime,
        private readonly ?Carbon $checkOutTime,
        private readonly ?string $notes,
        private readonly UserId $updatedBy
    ) {
        parent::__construct();
    }

    /**
     * 獲取事件名稱
     */
    public function getEventName(): string
    {
        return 'attendance.updated';
    }

    /**
     * 獲取出勤 ID
     */
    public function getAttendanceId(): AttendanceId
    {
        return $this->attendanceId;
    }

    /**
     * 獲取舊狀態
     */
    public function getOldStatus(): AttendanceStatus
    {
        return $this->oldStatus;
    }

    /**
     * 獲取新狀態
     */
    public function getNewStatus(): AttendanceStatus
    {
        return $this->newStatus;
    }

    /**
     * 獲取簽到時間
     */
    public function getCheckInTime(): ?Carbon
    {
        return $this->checkInTime;
    }

    /**
     * 獲取簽退時間
     */
    public function getCheckOutTime(): ?Carbon
    {
        return $this->checkOutTime;
    }

    /**
     * 獲取備註
     */
    public function getNotes(): ?string
    {
        return $this->notes;
    }

    /**
     * 獲取更新人員 ID
     */
    public function getUpdatedBy(): UserId
    {
        return $this->updatedBy;
    }

    /**
     * 檢查狀態是否改變
     */
    public function hasStatusChanged(): bool
    {
        return !$this->oldStatus->equals($this->newStatus);
    }
}
