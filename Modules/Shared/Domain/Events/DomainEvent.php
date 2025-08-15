<?php

namespace Modules\Shared\Domain\Events;

use DateTimeImmutable;

/**
 * 領域事件基類
 * 所有領域事件都應該繼承此類
 */
abstract class DomainEvent
{
    /**
     * 事件發生時間
     */
    private DateTimeImmutable $occurredOn;

    /**
     * 事件版本
     */
    private int $version;

    public function __construct()
    {
        $this->occurredOn = new DateTimeImmutable();
        $this->version = 1;
    }

    /**
     * 獲取事件發生時間
     */
    public function getOccurredOn(): DateTimeImmutable
    {
        return $this->occurredOn;
    }

    /**
     * 獲取事件版本
     */
    public function getVersion(): int
    {
        return $this->version;
    }

    /**
     * 獲取事件名稱
     */
    abstract public function getEventName(): string;
}
