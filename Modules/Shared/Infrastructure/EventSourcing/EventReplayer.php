<?php

namespace Modules\Shared\Infrastructure\EventSourcing;

use Illuminate\Support\Facades\Log;

/**
 * 事件重播服務
 * 用於重播事件以重建聚合根狀態
 */
class EventReplayer
{
    public function __construct(
        private readonly EventStore $eventStore
    ) {}

    /**
     * 重播聚合根的所有事件
     */
    public function replay(string $aggregateId, callable $eventHandler): void
    {
        try {
            $events = $this->eventStore->getEvents($aggregateId);

            foreach ($events as $event) {
                $eventHandler($event);
            }

            Log::info('事件重播完成', [
                'aggregate_id' => $aggregateId,
                'event_count' => count($events)
            ]);
        } catch (\Exception $e) {
            Log::error('事件重播失敗', [
                'aggregate_id' => $aggregateId,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * 重播指定版本之後的事件
     */
    public function replayAfterVersion(string $aggregateId, int $version, callable $eventHandler): void
    {
        try {
            $events = $this->eventStore->getEventsAfterVersion($aggregateId, $version);

            foreach ($events as $event) {
                $eventHandler($event);
            }

            Log::info('事件重播完成', [
                'aggregate_id' => $aggregateId,
                'from_version' => $version,
                'event_count' => count($events)
            ]);
        } catch (\Exception $e) {
            Log::error('事件重播失敗', [
                'aggregate_id' => $aggregateId,
                'from_version' => $version,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * 重播所有聚合根的事件
     */
    public function replayAll(callable $eventHandler): void
    {
        try {
            $aggregateIds = $this->eventStore->getAllAggregateIds();

            foreach ($aggregateIds as $aggregateId) {
                $this->replay($aggregateId, $eventHandler);
            }

            Log::info('所有事件重播完成', [
                'aggregate_count' => count($aggregateIds)
            ]);
        } catch (\Exception $e) {
            Log::error('所有事件重播失敗', [
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
}
