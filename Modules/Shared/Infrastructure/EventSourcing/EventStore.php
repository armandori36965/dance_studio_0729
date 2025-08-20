<?php

namespace Modules\Shared\Infrastructure\EventSourcing;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * 事件儲存服務
 * 用於儲存和檢索領域事件
 */
class EventStore
{
    /**
     * 儲存事件
     */
    public function store(string $aggregateId, string $eventType, array $eventData, int $version): void
    {
        try {
            DB::table('event_store')->insert([
                'aggregate_id' => $aggregateId,
                'event_type' => $eventType,
                'event_data' => json_encode($eventData),
                'version' => $version,
                'created_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('事件儲存失敗', [
                'aggregate_id' => $aggregateId,
                'event_type' => $eventType,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * 獲取聚合根的所有事件
     */
    public function getEvents(string $aggregateId): array
    {
        return DB::table('event_store')
            ->where('aggregate_id', $aggregateId)
            ->orderBy('version', 'asc')
            ->get()
            ->map(function ($event) {
                return [
                    'id' => $event->id,
                    'aggregate_id' => $event->aggregate_id,
                    'event_type' => $event->event_type,
                    'event_data' => json_decode($event->event_data, true),
                    'version' => $event->version,
                    'created_at' => $event->created_at,
                ];
            })
            ->toArray();
    }

    /**
     * 獲取指定版本之後的事件
     */
    public function getEventsAfterVersion(string $aggregateId, int $version): array
    {
        return DB::table('event_store')
            ->where('aggregate_id', $aggregateId)
            ->where('version', '>', $version)
            ->orderBy('version', 'asc')
            ->get()
            ->map(function ($event) {
                return [
                    'id' => $event->id,
                    'aggregate_id' => $event->aggregate_id,
                    'event_type' => $event->event_type,
                    'event_data' => json_decode($event->event_data, true),
                    'version' => $event->version,
                    'created_at' => $event->created_at,
                ];
            })
            ->toArray();
    }

    /**
     * 獲取最新版本號
     */
    public function getLatestVersion(string $aggregateId): int
    {
        $latest = DB::table('event_store')
            ->where('aggregate_id', $aggregateId)
            ->max('version');

        return $latest ?? 0;
    }

    /**
     * 獲取所有聚合根 ID
     */
    public function getAllAggregateIds(): array
    {
        return DB::table('event_store')
            ->distinct()
            ->pluck('aggregate_id')
            ->toArray();
    }
}
