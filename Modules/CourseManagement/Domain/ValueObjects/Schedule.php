<?php

namespace Modules\CourseManagement\Domain\ValueObjects;

use Modules\Shared\Domain\Entities\ValueObject;
use Modules\Shared\Domain\Exceptions\InvalidOperationException;

/**
 * 課程排課值物件
 */
class Schedule extends ValueObject
{
    private \DateTimeImmutable $startTime;
    private \DateTimeImmutable $endTime;
    private string $dayOfWeek;
    private string $room;
    
    public function __construct(
        \DateTimeImmutable $startTime,
        \DateTimeImmutable $endTime,
        string $dayOfWeek,
        string $room
    ) {
        $this->validate($startTime, $endTime, $dayOfWeek, $room);
        $this->startTime = $startTime;
        $this->endTime = $endTime;
        $this->dayOfWeek = $dayOfWeek;
        $this->room = $room;
    }
    
    /**
     * 驗證排課資料
     */
    private function validate(
        \DateTimeImmutable $startTime,
        \DateTimeImmutable $endTime,
        string $dayOfWeek,
        string $room
    ): void {
        // 檢查開始時間不能晚於結束時間
        if ($startTime >= $endTime) {
            throw new InvalidOperationException('開始時間不能晚於或等於結束時間');
        }
        
        // 檢查課程時長（最少30分鐘，最多4小時）
        $duration = $endTime->getTimestamp() - $startTime->getTimestamp();
        $durationMinutes = $duration / 60;
        
        if ($durationMinutes < 30) {
            throw new InvalidOperationException('課程時長不能少於30分鐘');
        }
        
        if ($durationMinutes > 240) {
            throw new InvalidOperationException('課程時長不能超過4小時');
        }
        
        // 檢查星期幾
        $validDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        if (!in_array(strtolower($dayOfWeek), $validDays)) {
            throw new InvalidOperationException('星期幾格式無效');
        }
        
        // 檢查教室
        if (empty(trim($room))) {
            throw new InvalidOperationException('教室不能為空');
        }
        
        if (strlen($room) > 100) {
            throw new InvalidOperationException('教室名稱不能超過100個字符');
        }
    }
    
    /**
     * 從陣列創建排課
     */
    public static function fromArray(array $data): self
    {
        return new self(
            new \DateTimeImmutable($data['start_time']),
            new \DateTimeImmutable($data['end_time']),
            $data['day_of_week'],
            $data['room']
        );
    }
    
    /**
     * 獲取開始時間
     */
    public function getStartTime(): \DateTimeImmutable
    {
        return $this->startTime;
    }
    
    /**
     * 獲取結束時間
     */
    public function getEndTime(): \DateTimeImmutable
    {
        return $this->endTime;
    }
    
    /**
     * 獲取星期幾
     */
    public function getDayOfWeek(): string
    {
        return $this->dayOfWeek;
    }
    
    /**
     * 獲取教室
     */
    public function getRoom(): string
    {
        return $this->room;
    }
    
    /**
     * 獲取課程時長（分鐘）
     */
    public function getDurationMinutes(): int
    {
        return (int) (($this->endTime->getTimestamp() - $this->startTime->getTimestamp()) / 60);
    }
    
    /**
     * 檢查是否與其他排課衝突
     */
    public function conflictsWith(Schedule $other): bool
    {
        // 如果星期幾不同，不會衝突
        if (strtolower($this->dayOfWeek) !== strtolower($other->dayOfWeek)) {
            return false;
        }
        
        // 如果教室不同，不會衝突
        if ($this->room !== $other->room) {
            return false;
        }
        
        // 檢查時間重疊
        return !($this->endTime <= $other->startTime || $other->endTime <= $this->startTime);
    }
    
    /**
     * 獲取時間範圍字串
     */
    public function getTimeRangeString(): string
    {
        return $this->startTime->format('H:i') . ' - ' . $this->endTime->format('H:i');
    }
    
    /**
     * 比較兩個值物件是否相等
     */
    public function equals(ValueObject $other): bool
    {
        if (!$other instanceof self) {
            return false;
        }
        
        return $this->startTime == $other->startTime &&
               $this->endTime == $other->endTime &&
               $this->dayOfWeek === $other->dayOfWeek &&
               $this->room === $other->room;
    }
    
    /**
     * 獲取值物件的字串表示
     */
    public function toString(): string
    {
        return sprintf(
            '%s %s %s',
            $this->dayOfWeek,
            $this->getTimeRangeString(),
            $this->room
        );
    }
    
    /**
     * 獲取值物件的陣列表示
     */
    public function toArray(): array
    {
        return [
            'start_time' => $this->startTime->format('Y-m-d H:i:s'),
            'end_time' => $this->endTime->format('Y-m-d H:i:s'),
            'day_of_week' => $this->dayOfWeek,
            'room' => $this->room,
            'duration_minutes' => $this->getDurationMinutes()
        ];
    }
}
