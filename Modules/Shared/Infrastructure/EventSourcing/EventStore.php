<?php

namespace Modules\Shared\Infrastructure\EventSourcing;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Shared\Domain\Events\DomainEvent;
use Modules\Shared\Domain\Exceptions\ConcreteDomainException;

/**
 * 事件儲存服務
 * 用於 Event Sourcing 模式的事件持久化
 */
class EventStore
{
    /**
     * 儲存領域事件
     */
    public function store(string $aggregateId, string $aggregateType, DomainEvent $event, int $version): void
    {
        try {
            DB::table('event_store')->insert([
                'aggregate_id' => $aggregateId,
                'aggregate_type' => $aggregateType,
                'event_type' => get_class($event),
                'event_data' => json_encode($event),
                'version' => $version,
                'occurred_on' => $event->getOccurredOn()->format('Y-m-d H:i:s'),
                'created_at' => now(),
            ]);

            Log::info('事件已儲存', [
                'aggregate_id' => $aggregateId,
                'aggregate_type' => $aggregateType,
                'event_type' => get_class($event),
                'version' => $version
            ]);
        } catch (\Exception $e) {
            Log::error('事件儲存失敗', [
                'aggregate_id' => $aggregateId,
                'error' => $e->getMessage()
            ]);

            throw new ConcreteDomainException(
                '事件儲存失敗',
                'EVENT_STORE_FAILED',
                ['error' => $e->getMessage()],
                500
            );
        }
    }

    /**
     * 儲存多個事件
     */
    public function storeEvents(string $aggregateId, string $aggregateType, array $events, int $version): void
    {
        DB::transaction(function () use ($aggregateId, $aggregateType, $events, $version) {
            foreach ($events as $event) {
                $this->store($aggregateId, $aggregateType, $event, $version++);
            }
        });
    }

    /**
     * 獲取聚合根的所有事件
     */
    public function getEvents(string $aggregateId, string $aggregateType): array
    {
        $events = DB::table('event_store')
            ->where('aggregate_id', $aggregateId)
            ->where('aggregate_type', $aggregateType)
            ->orderBy('version', 'asc')
            ->get();

        return $events->map(function ($event) {
            return $this->deserializeEvent($event);
        })->toArray();
    }

    /**
     * 獲取聚合根的事件（從指定版本開始）
     */
    public function getEventsFromVersion(string $aggregateId, string $aggregateType, int $fromVersion): array
    {
        $events = DB::table('event_store')
            ->where('aggregate_id', $aggregateId)
            ->where('aggregate_type', $aggregateType)
            ->where('version', '>', $fromVersion)
            ->orderBy('version', 'asc')
            ->get();

        return $events->map(function ($event) {
            return $this->deserializeEvent($event);
        })->toArray();
    }

    /**
     * 獲取所有事件（用於事件重放）
     */
    public function getAllEvents(int $limit = 1000, int $offset = 0): array
    {
        $events = DB::table('event_store')
            ->orderBy('created_at', 'asc')
            ->limit($limit)
            ->offset($offset)
            ->get();

        return $events->map(function ($event) {
            return $this->deserializeEvent($event);
        })->toArray();
    }

    /**
     * 獲取指定類型的事件
     */
    public function getEventsByType(string $eventType, int $limit = 100): array
    {
        $events = DB::table('event_store')
            ->where('event_type', $eventType)
            ->orderBy('created_at', 'asc')
            ->limit($limit)
            ->get();

        return $events->map(function ($event) {
            return $this->deserializeEvent($event);
        })->toArray();
    }

    /**
     * 獲取指定日期範圍的事件
     */
    public function getEventsByDateRange(\DateTime $startDate, \DateTime $endDate): array
    {
        $events = DB::table('event_store')
            ->whereBetween('occurred_on', [
                $startDate->format('Y-m-d H:i:s'),
                $endDate->format('Y-m-d H:i:s')
            ])
            ->orderBy('occurred_on', 'asc')
            ->get();

        return $events->map(function ($event) {
            return $this->deserializeEvent($event);
        })->toArray();
    }

    /**
     * 獲取聚合根的最新版本
     */
    public function getLatestVersion(string $aggregateId, string $aggregateType): int
    {
        $latest = DB::table('event_store')
            ->where('aggregate_id', $aggregateId)
            ->where('aggregate_type', $aggregateType)
            ->max('version');

        return $latest ?? 0;
    }

    /**
     * 檢查聚合根是否存在
     */
    public function hasAggregate(string $aggregateId, string $aggregateType): bool
    {
        return DB::table('event_store')
            ->where('aggregate_id', $aggregateId)
            ->where('aggregate_type', $aggregateType)
            ->exists();
    }

    /**
     * 刪除聚合根的所有事件
     */
    public function deleteAggregate(string $aggregateId, string $aggregateType): void
    {
        DB::table('event_store')
            ->where('aggregate_id', $aggregateId)
            ->where('aggregate_type', $aggregateType)
            ->delete();

        Log::info('聚合根事件已刪除', [
            'aggregate_id' => $aggregateId,
            'aggregate_type' => $aggregateType
        ]);
    }

    /**
     * 反序列化事件
     */
    private function deserializeEvent($eventRecord): DomainEvent
    {
        $eventData = json_decode($eventRecord->event_data, true);
        $eventClass = $eventRecord->event_type;

        if (!class_exists($eventClass)) {
            throw new ConcreteDomainException(
                "事件類別不存在: {$eventClass}",
                'EVENT_CLASS_NOT_FOUND',
                ['event_class' => $eventClass],
                500
            );
        }

        // 這裡需要根據具體的事件類別實現反序列化邏輯
        // 簡化實現，實際應該有更複雜的反序列化機制
        return new $eventClass();
    }

    /**
     * 獲取事件統計
     */
    public function getEventStats(): array
    {
        $stats = DB::table('event_store')
            ->selectRaw('
                COUNT(*) as total_events,
                COUNT(DISTINCT aggregate_id) as total_aggregates,
                COUNT(DISTINCT aggregate_type) as total_aggregate_types,
                COUNT(DISTINCT event_type) as total_event_types
            ')
            ->first();

        return [
            'total_events' => $stats->total_events,
            'total_aggregates' => $stats->total_aggregates,
            'total_aggregate_types' => $stats->total_aggregate_types,
            'total_event_types' => $stats->total_event_types,
        ];
    }

    /**
     * 清理舊事件
     */
    public function cleanupOldEvents(int $daysToKeep = 365): int
    {
        $cutoffDate = now()->subDays($daysToKeep);
        
        $deleted = DB::table('event_store')
            ->where('created_at', '<', $cutoffDate)
            ->delete();

        Log::info('舊事件已清理', [
            'deleted_count' => $deleted,
            'cutoff_date' => $cutoffDate->format('Y-m-d')
        ]);

        return $deleted;
    }
}
