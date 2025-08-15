<?php

namespace Modules\Shared\Tests\Feature\EventSourcing;

use Tests\TestCase;
use Modules\Shared\Infrastructure\EventSourcing\EventStore;
use Modules\Shared\Infrastructure\EventSourcing\EventReplayer;
use Modules\Shared\Domain\Events\DomainEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

/**
 * EventStore 整合測試
 */
class EventStoreTest extends TestCase
{
    use RefreshDatabase;

    private EventStore $eventStore;
    private EventReplayer $eventReplayer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->eventStore = new EventStore();
        $this->eventReplayer = new EventReplayer($this->eventStore);
    }

    /**
     * 測試儲存單一事件
     */
    public function test_store_single_event(): void
    {
        $aggregateId = 'user-123';
        $aggregateType = 'User';
        $event = new TestDomainEvent('test-data');
        $version = 1;

        $this->eventStore->store($aggregateId, $aggregateType, $event, $version);

        // 驗證事件已儲存到資料庫
        $this->assertDatabaseHas('events', [
            'aggregate_id' => $aggregateId,
            'aggregate_type' => $aggregateType,
            'event_type' => TestDomainEvent::class,
            'version' => $version
        ]);
    }

    /**
     * 測試儲存多個事件
     */
    public function test_store_multiple_events(): void
    {
        $aggregateId = 'user-456';
        $aggregateType = 'User';
        $events = [
            new TestDomainEvent('event-1'),
            new TestDomainEvent('event-2'),
            new TestDomainEvent('event-3')
        ];
        $version = 1;

        $this->eventStore->storeEvents($aggregateId, $aggregateType, $events, $version);

        // 驗證所有事件已儲存
        $this->assertDatabaseCount('events', 3);
        
        $storedEvents = DB::table('events')
            ->where('aggregate_id', $aggregateId)
            ->where('aggregate_type', $aggregateType)
            ->orderBy('version', 'asc')
            ->get();

        $this->assertEquals(3, $storedEvents->count());
        $this->assertEquals(1, $storedEvents[0]->version);
        $this->assertEquals(2, $storedEvents[1]->version);
        $this->assertEquals(3, $storedEvents[2]->version);
    }

    /**
     * 測試獲取聚合根的所有事件
     */
    public function test_get_events_for_aggregate(): void
    {
        $aggregateId = 'user-789';
        $aggregateType = 'User';
        
        // 儲存測試事件
        $events = [
            new TestDomainEvent('event-1'),
            new TestDomainEvent('event-2')
        ];
        
        $this->eventStore->storeEvents($aggregateId, $aggregateType, $events, 1);

        // 獲取事件
        $retrievedEvents = $this->eventStore->getEvents($aggregateId, $aggregateType);

        $this->assertCount(2, $retrievedEvents);
        $this->assertInstanceOf(TestDomainEvent::class, $retrievedEvents[0]);
        $this->assertInstanceOf(TestDomainEvent::class, $retrievedEvents[1]);
    }

    /**
     * 測試從指定版本獲取事件
     */
    public function test_get_events_from_version(): void
    {
        $aggregateId = 'user-101';
        $aggregateType = 'User';
        
        // 儲存測試事件
        $events = [
            new TestDomainEvent('event-1'),
            new TestDomainEvent('event-2'),
            new TestDomainEvent('event-3'),
            new TestDomainEvent('event-4')
        ];
        
        $this->eventStore->storeEvents($aggregateId, $aggregateType, $events, 1);

        // 從版本 3 開始獲取事件
        $retrievedEvents = $this->eventStore->getEventsFromVersion($aggregateId, $aggregateType, 2);

        $this->assertCount(2, $retrievedEvents);
        $this->assertInstanceOf(TestDomainEvent::class, $retrievedEvents[0]);
        $this->assertInstanceOf(TestDomainEvent::class, $retrievedEvents[1]);
    }

    /**
     * 測試事件重放
     */
    public function test_event_replay(): void
    {
        $aggregateId = 'user-202';
        $aggregateType = 'User';
        
        // 儲存測試事件
        $events = [
            new TestDomainEvent('event-1'),
            new TestDomainEvent('event-2'),
            new TestDomainEvent('event-3')
        ];
        
        $this->eventStore->storeEvents($aggregateId, $aggregateType, $events, 1);

        // 創建模擬聚合根
        $aggregate = new TestAggregate($aggregateId);
        
        // 重放事件
        $this->eventReplayer->replayAggregate($aggregateId, $aggregateType, function ($event) use ($aggregate) {
            $aggregate->apply($event);
        });

        // 驗證聚合根狀態
        $this->assertEquals(3, $aggregate->getEventCount());
        $this->assertEquals('event-3', $aggregate->getLastEventData());
    }

    /**
     * 測試事件版本控制
     */
    public function test_event_versioning(): void
    {
        $aggregateId = 'user-303';
        $aggregateType = 'User';
        
        // 儲存第一個事件
        $event1 = new TestDomainEvent('event-1');
        $this->eventStore->store($aggregateId, $aggregateType, $event1, 1);

        // 儲存第二個事件
        $event2 = new TestDomainEvent('event-2');
        $this->eventStore->store($aggregateId, $aggregateType, $event2, 2);

        // 驗證版本控制
        $events = $this->eventStore->getEvents($aggregateId, $aggregateType);
        
        $this->assertCount(2, $events);
        $this->assertEquals(1, $events[0]->getOccurredOn()->getTimestamp());
        $this->assertEquals(2, $events[1]->getOccurredOn()->getTimestamp());
    }

    /**
     * 測試事件資料序列化
     */
    public function test_event_data_serialization(): void
    {
        $aggregateId = 'user-404';
        $aggregateType = 'User';
        $event = new TestDomainEvent('complex-data');
        $version = 1;

        $this->eventStore->store($aggregateId, $aggregateType, $event, $version);

        // 驗證事件資料已正確序列化
        $storedEvent = DB::table('events')
            ->where('aggregate_id', $aggregateId)
            ->where('aggregate_type', $aggregateType)
            ->first();

        $this->assertNotNull($storedEvent);
        $this->assertJson($storedEvent->event_data);
        
        $eventData = json_decode($storedEvent->event_data, true);
        $this->assertEquals('complex-data', $eventData['data']);
    }

    /**
     * 測試事件元資料
     */
    public function test_event_metadata(): void
    {
        $aggregateId = 'user-505';
        $aggregateType = 'User';
        $event = new TestDomainEvent('test-data');
        $version = 1;

        $this->eventStore->store($aggregateId, $aggregateType, $event, $version);

        // 驗證事件元資料
        $storedEvent = DB::table('events')
            ->where('aggregate_id', $aggregateId)
            ->where('aggregate_type', $aggregateType)
            ->first();

        $this->assertNotNull($storedEvent);
        $this->assertEquals($aggregateId, $storedEvent->aggregate_id);
        $this->assertEquals($aggregateType, $storedEvent->aggregate_type);
        $this->assertEquals(TestDomainEvent::class, $storedEvent->event_type);
        $this->assertEquals($version, $storedEvent->version);
        $this->assertNotNull($storedEvent->occurred_at);
        $this->assertNotNull($storedEvent->created_at);
    }

    /**
     * 測試事件查詢效能
     */
    public function test_event_query_performance(): void
    {
        $aggregateId = 'user-606';
        $aggregateType = 'User';
        
        // 儲存大量事件
        $events = [];
        for ($i = 1; $i <= 100; $i++) {
            $events[] = new TestDomainEvent("event-{$i}");
        }
        
        $startTime = microtime(true);
        $this->eventStore->storeEvents($aggregateId, $aggregateType, $events, 1);
        $storeTime = microtime(true) - $startTime;

        // 測試查詢效能
        $startTime = microtime(true);
        $retrievedEvents = $this->eventStore->getEvents($aggregateId, $aggregateType);
        $queryTime = microtime(true) - $startTime;

        // 驗證效能
        $this->assertLessThan(1.0, $storeTime); // 儲存時間小於 1 秒
        $this->assertLessThan(0.1, $queryTime); // 查詢時間小於 100ms
        $this->assertCount(100, $retrievedEvents);
    }

    /**
     * 測試事件一致性
     */
    public function test_event_consistency(): void
    {
        $aggregateId = 'user-707';
        $aggregateType = 'User';
        
        // 儲存事件
        $events = [
            new TestDomainEvent('event-1'),
            new TestDomainEvent('event-2')
        ];
        
        $this->eventStore->storeEvents($aggregateId, $aggregateType, $events, 1);

        // 驗證事件一致性
        $storedEvents = DB::table('events')
            ->where('aggregate_id', $aggregateId)
            ->where('aggregate_type', $aggregateType)
            ->orderBy('version', 'asc')
            ->get();

        $this->assertEquals(2, $storedEvents->count());
        
        // 驗證版本連續性
        $this->assertEquals(1, $storedEvents[0]->version);
        $this->assertEquals(2, $storedEvents[1]->version);
        
        // 驗證事件類型一致性
        $this->assertEquals(TestDomainEvent::class, $storedEvents[0]->event_type);
        $this->assertEquals(TestDomainEvent::class, $storedEvents[1]->event_type);
    }
}

/**
 * 測試領域事件
 */
class TestDomainEvent extends DomainEvent
{
    private string $data;

    public function __construct(string $data)
    {
        parent::__construct();
        $this->data = $data;
    }

    public function getData(): string
    {
        return $this->data;
    }

    public function getEventName(): string
    {
        return 'TestDomainEvent';
    }
}

/**
 * 測試聚合根
 */
class TestAggregate
{
    private string $id;
    private int $eventCount = 0;
    private string $lastEventData = '';

    public function __construct(string $id)
    {
        $this->id = $id;
    }

    public function apply(TestDomainEvent $event): void
    {
        $this->eventCount++;
        $this->lastEventData = $event->getData();
    }

    public function getEventCount(): int
    {
        return $this->eventCount;
    }

    public function getLastEventData(): string
    {
        return $this->lastEventData;
    }
}
