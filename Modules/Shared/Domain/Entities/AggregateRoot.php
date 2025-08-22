<?php

namespace Modules\Shared\Domain\Entities;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 聚合根基類
 *
 * 領域驅動設計 (DDD) 中的聚合根概念
 * 負責聚合邊界內的一致性維護和領域事件管理
 */
abstract class AggregateRoot extends Entity
{
    /**
     * 已記錄的領域事件
     *
     * @var DomainEvent[]
     */
    private array $recordedEvents = [];

    /**
     * 聚合根版本（用於樂觀鎖）
     */
    private int $version = 0;

    /**
     * 記錄領域事件
     *
     * @param DomainEvent $event 要記錄的領域事件
     */
    protected function recordEvent(DomainEvent $event): void
    {
        $this->recordedEvents[] = $event;
    }

    /**
     * 取得所有已記錄的領域事件
     *
     * @return DomainEvent[]
     */
    public function recordedEvents(): array
    {
        return $this->recordedEvents;
    }

    /**
     * 清除已記錄的領域事件
     *
     * 通常在事件發布後調用
     */
    public function clearRecordedEvents(): void
    {
        $this->recordedEvents = [];
    }

    /**
     * 取得聚合根版本
     */
    public function version(): int
    {
        return $this->version;
    }

    /**
     * 設置聚合根版本
     *
     * @param int $version 版本號
     */
    public function setVersion(int $version): void
    {
        $this->version = $version;
    }

    /**
     * 增加版本號
     *
     * 每次聚合根狀態變更時應該調用此方法
     */
    protected function incrementVersion(): void
    {
        $this->version++;
    }

    /**
     * 檢查聚合根是否有未發布的事件
     */
    public function hasUnpublishedEvents(): bool
    {
        return !empty($this->recordedEvents);
    }

    /**
     * 標記聚合根為已發布事件
     *
     * 清除事件並增加版本號
     */
    public function markEventsAsPublished(): void
    {
        $this->clearRecordedEvents();
        $this->incrementVersion();
    }

    /**
     * 檢查兩個聚合根是否相等
     *
     * 聚合根的相等性由 ID 決定
     */
    public function equals(?Entity $other): bool
    {
        if ($other === null) {
            return false;
        }

        if (!$other instanceof AggregateRoot) {
            return false;
        }

        if (get_class($this) !== get_class($other)) {
            return false;
        }

        return $this->id()->equals($other->id());
    }

    /**
     * 取得聚合根的字串表示
     */
    public function __toString(): string
    {
        return static::class . '[' . $this->id() . ']';
    }
}
