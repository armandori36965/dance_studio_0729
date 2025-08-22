<?php

namespace Modules\Shared\Domain\Events;

/**
 * 領域事件基類
 *
 * 代表領域中發生的重要業務事件
 */
abstract class DomainEvent
{
    /**
     * 事件的唯一識別符
     */
    private string $eventId;

    /**
     * 事件發生時間
     */
    private \DateTimeImmutable $occurredAt;

    /**
     * 聚合根 ID（觸發事件的聚合根）
     */
    private $aggregateId;

    /**
     * 事件版本（用於事件演進）
     */
    private int $version;

    /**
     * 事件元數據
     */
    private array $metadata;

    /**
     * 建構函數
     *
     * @param mixed $aggregateId 聚合根 ID
     * @param array $metadata 事件元數據
     * @param int $version 事件版本
     */
    public function __construct(
        $aggregateId,
        array $metadata = [],
        int $version = 1
    ) {
        $this->eventId = $this->generateEventId();
        $this->occurredAt = new \DateTimeImmutable();
        $this->aggregateId = $aggregateId;
        $this->metadata = $metadata;
        $this->version = $version;
    }

    /**
     * 取得事件 ID
     */
    public function eventId(): string
    {
        return $this->eventId;
    }

    /**
     * 取得事件發生時間
     */
    public function occurredAt(): \DateTimeImmutable
    {
        return $this->occurredAt;
    }

    /**
     * 取得聚合根 ID
     */
    public function aggregateId()
    {
        return $this->aggregateId;
    }

    /**
     * 取得事件版本
     */
    public function version(): int
    {
        return $this->version;
    }

    /**
     * 取得事件元數據
     */
    public function metadata(): array
    {
        return $this->metadata;
    }

    /**
     * 取得事件名稱
     *
     * 預設使用類別名稱，子類可以覆寫
     */
    public function eventName(): string
    {
        return static::class;
    }

    /**
     * 取得事件載荷
     *
     * 子類必須實作此方法，回傳事件的具體資料
     */
    abstract public function payload(): array;

    /**
     * 序列化事件為陣列
     */
    public function toArray(): array
    {
        return [
            'event_id' => $this->eventId,
            'event_name' => $this->eventName(),
            'aggregate_id' => $this->aggregateId->value(),
            'occurred_at' => $this->occurredAt->format(\DateTimeInterface::ATOM),
            'version' => $this->version,
            'payload' => $this->payload(),
            'metadata' => $this->metadata,
        ];
    }

    /**
     * 從陣列反序列化事件
     *
     * 子類可以覆寫此方法以實作自定義反序列化邏輯
     */
    public static function fromArray(array $data): static
    {
        $event = new static(
            $data['aggregate_id'],
            $data['metadata'] ?? [],
            $data['version'] ?? 1
        );

        // 設置事件 ID 和發生時間
        $reflection = new \ReflectionClass($event);

        $eventIdProperty = $reflection->getProperty('eventId');
        $eventIdProperty->setAccessible(true);
        $eventIdProperty->setValue($event, $data['event_id']);

        $occurredAtProperty = $reflection->getProperty('occurredAt');
        $occurredAtProperty->setAccessible(true);
        $occurredAtProperty->setValue($event, new \DateTimeImmutable($data['occurred_at']));

        return $event;
    }

    /**
     * 生成事件 ID
     */
    private function generateEventId(): string
    {
        return sprintf(
            '%s-%s',
            bin2hex(random_bytes(16)),
            time()
        );
    }

    /**
     * 事件的字串表示
     */
    public function __toString(): string
    {
        return sprintf(
            '%s[%s] at %s',
            $this->eventName(),
            $this->eventId,
            $this->occurredAt->format('Y-m-d H:i:s')
        );
    }
}
