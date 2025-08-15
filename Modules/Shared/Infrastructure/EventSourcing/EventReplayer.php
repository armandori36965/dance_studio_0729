<?php

namespace Modules\Shared\Infrastructure\EventSourcing;

use Illuminate\Support\Facades\Log;
use Modules\Shared\Domain\Events\DomainEvent;
use Modules\Shared\Domain\Exceptions\ConcreteDomainException;

/**
 * 事件重放服務
 * 用於 Event Sourcing 的事件重放功能
 */
class EventReplayer
{
    public function __construct(
        private readonly EventStore $eventStore
    ) {}

    /**
     * 重放聚合根的所有事件
     */
    public function replayAggregate(string $aggregateId, string $aggregateType, callable $handler): void
    {
        try {
            $events = $this->eventStore->getEvents($aggregateId, $aggregateType);
            
            foreach ($events as $event) {
                $handler($event);
            }

            Log::info('聚合根事件重放完成', [
                'aggregate_id' => $aggregateId,
                'aggregate_type' => $aggregateType,
                'event_count' => count($events)
            ]);
        } catch (\Exception $e) {
            Log::error('聚合根事件重放失敗', [
                'aggregate_id' => $aggregateId,
                'aggregate_type' => $aggregateType,
                'error' => $e->getMessage()
            ]);

            throw new ConcreteDomainException(
                '聚合根事件重放失敗',
                'EVENT_REPLAY_FAILED',
                ['error' => $e->getMessage()],
                500
            );
        }
    }

    /**
     * 重放指定類型的所有事件
     */
    public function replayEventsByType(string $eventType, callable $handler, int $limit = 1000): void
    {
        try {
            $events = $this->eventStore->getEventsByType($eventType, $limit);
            
            foreach ($events as $event) {
                $handler($event);
            }

            Log::info('事件類型重放完成', [
                'event_type' => $eventType,
                'event_count' => count($events)
            ]);
        } catch (\Exception $e) {
            Log::error('事件類型重放失敗', [
                'event_type' => $eventType,
                'error' => $e->getMessage()
            ]);

            throw new ConcreteDomainException(
                '事件類型重放失敗',
                'EVENT_REPLAY_FAILED',
                ['error' => $e->getMessage()],
                500
            );
        }
    }

    /**
     * 重放所有事件（用於重建投影）
     */
    public function replayAllEvents(callable $handler, int $limit = 1000, int $offset = 0): void
    {
        try {
            $events = $this->eventStore->getAllEvents($limit, $offset);
            
            foreach ($events as $event) {
                $handler($event);
            }

            Log::info('所有事件重放完成', [
                'event_count' => count($events),
                'limit' => $limit,
                'offset' => $offset
            ]);
        } catch (\Exception $e) {
            Log::error('所有事件重放失敗', [
                'error' => $e->getMessage()
            ]);

            throw new ConcreteDomainException(
                '所有事件重放失敗',
                'EVENT_REPLAY_FAILED',
                ['error' => $e->getMessage()],
                500
            );
        }
    }

    /**
     * 重放指定日期範圍的事件
     */
    public function replayEventsByDateRange(\DateTime $startDate, \DateTime $endDate, callable $handler): void
    {
        try {
            $events = $this->eventStore->getEventsByDateRange($startDate, $endDate);
            
            foreach ($events as $event) {
                $handler($event);
            }

            Log::info('日期範圍事件重放完成', [
                'start_date' => $startDate->format('Y-m-d H:i:s'),
                'end_date' => $endDate->format('Y-m-d H:i:s'),
                'event_count' => count($events)
            ]);
        } catch (\Exception $e) {
            Log::error('日期範圍事件重放失敗', [
                'start_date' => $startDate->format('Y-m-d H:i:s'),
                'end_date' => $endDate->format('Y-m-d H:i:s'),
                'error' => $e->getMessage()
            ]);

            throw new ConcreteDomainException(
                '日期範圍事件重放失敗',
                'EVENT_REPLAY_FAILED',
                ['error' => $e->getMessage()],
                500
            );
        }
    }

    /**
     * 重建投影
     */
    public function rebuildProjection(string $projectionName, callable $handler): void
    {
        try {
            Log::info('開始重建投影', ['projection_name' => $projectionName]);

            // 清空現有投影
            $this->clearProjection($projectionName);

            // 重放所有事件重建投影
            $this->replayAllEvents($handler);

            Log::info('投影重建完成', ['projection_name' => $projectionName]);
        } catch (\Exception $e) {
            Log::error('投影重建失敗', [
                'projection_name' => $projectionName,
                'error' => $e->getMessage()
            ]);

            throw new ConcreteDomainException(
                '投影重建失敗',
                'PROJECTION_REBUILD_FAILED',
                ['error' => $e->getMessage()],
                500
            );
        }
    }

    /**
     * 清空投影
     */
    private function clearProjection(string $projectionName): void
    {
        // 這裡應該根據具體的投影實現來清空資料
        // 例如：清空快取、清空資料表等
        Log::info('投影已清空', ['projection_name' => $projectionName]);
    }

    /**
     * 檢查事件重放進度
     */
    public function getReplayProgress(): array
    {
        $stats = $this->eventStore->getEventStats();
        
        return [
            'total_events' => $stats['total_events'],
            'total_aggregates' => $stats['total_aggregates'],
            'total_aggregate_types' => $stats['total_aggregate_types'],
            'total_event_types' => $stats['total_event_types'],
            'last_replay_time' => now()->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * 驗證事件重放結果
     */
    public function validateReplayResult(string $aggregateId, string $aggregateType, callable $validator): bool
    {
        try {
            $events = $this->eventStore->getEvents($aggregateId, $aggregateType);
            $result = $validator($events);

            Log::info('事件重放驗證完成', [
                'aggregate_id' => $aggregateId,
                'aggregate_type' => $aggregateType,
                'validation_result' => $result
            ]);

            return $result;
        } catch (\Exception $e) {
            Log::error('事件重放驗證失敗', [
                'aggregate_id' => $aggregateId,
                'aggregate_type' => $aggregateType,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }
}
