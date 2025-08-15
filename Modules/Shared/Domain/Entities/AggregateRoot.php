<?php

namespace Modules\Shared\Domain\Entities;

use Modules\Shared\Domain\Events\DomainEvent;

/**
 * 聚合根基類
 * 提供領域事件發布功能
 */
abstract class AggregateRoot extends Entity
{
    /**
     * 領域事件集合
     */
    private array $domainEvents = [];

    /**
     * 記錄領域事件
     */
    protected function recordEvent(DomainEvent $event): void
    {
        $this->domainEvents[] = $event;
    }

    /**
     * 獲取所有領域事件
     */
    public function getDomainEvents(): array
    {
        return $this->domainEvents;
    }

    /**
     * 清除領域事件
     */
    public function clearDomainEvents(): void
    {
        $this->domainEvents = [];
    }
}
