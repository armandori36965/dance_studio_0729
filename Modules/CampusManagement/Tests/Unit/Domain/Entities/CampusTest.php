<?php

namespace Modules\CampusManagement\Tests\Unit\Domain\Entities;

use Tests\TestCase;
use Modules\CampusManagement\Domain\Entities\Campus;
use Modules\CampusManagement\Domain\ValueObjects\CampusName;
use Modules\CampusManagement\Domain\ValueObjects\Address;
use Modules\CampusManagement\Domain\ValueObjects\PhoneNumber;
use Modules\CampusManagement\Domain\ValueObjects\Email;
use Modules\CampusManagement\Domain\Exceptions\CampusCannotBeUpdatedException;
use Modules\CampusManagement\Domain\Exceptions\CampusCannotBeDeletedException;

/**
 * 校區實體單元測試
 */
class CampusTest extends TestCase
{
    private CampusName $name;
    private Address $address;
    private PhoneNumber $phone;
    private Email $email;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->name = new CampusName('台北校區');
        $this->address = new Address('台北市信義區信義路五段7號');
        $this->phone = new PhoneNumber('0223456789');
        $this->email = new Email('taipei@dance.com');
    }

    /**
     * 測試創建校區
     */
    public function test_can_create_campus(): void
    {
        $campus = Campus::create(
            $this->name,
            $this->address,
            $this->phone,
            $this->email,
            '台北主要校區'
        );

        $this->assertInstanceOf(Campus::class, $campus);
        $this->assertEquals('台北校區', $campus->name()->value());
        $this->assertEquals('台北市信義區信義路五段7號', $campus->address()->value());
        $this->assertEquals('0223456789', $campus->phone()->value());
        $this->assertEquals('taipei@dance.com', $campus->email()->value());
        $this->assertEquals('台北主要校區', $campus->description());
        $this->assertEquals('active', $campus->status());
        $this->assertTrue($campus->isActive());
        $this->assertFalse($campus->isDeleted());
    }

    /**
     * 測試創建校區時會記錄事件
     */
    public function test_creates_campus_with_recorded_events(): void
    {
        $campus = Campus::create(
            $this->name,
            $this->address,
            $this->phone,
            $this->email
        );

        $events = $campus->recordedEvents();
        
        $this->assertCount(1, $events);
        $this->assertEquals('campus.created', $events[0]->getEventName());
    }

    /**
     * 測試更新校區
     */
    public function test_can_update_campus(): void
    {
        $campus = Campus::create(
            $this->name,
            $this->address,
            $this->phone,
            $this->email
        );

        $newName = new CampusName('台北新校區');
        $newAddress = new Address('台北市大安區忠孝東路四段1號');
        $newPhone = new PhoneNumber('0223456788');
        $newEmail = new Email('taipei.new@dance.com');

        $campus->update(
            $newName,
            $newAddress,
            $newPhone,
            $newEmail,
            '更新後的校區描述'
        );

        $this->assertEquals('台北新校區', $campus->name()->value());
        $this->assertEquals('台北市大安區忠孝東路四段1號', $campus->address()->value());
        $this->assertEquals('0223456788', $campus->phone()->value());
        $this->assertEquals('taipei.new@dance.com', $campus->email()->value());
        $this->assertEquals('更新後的校區描述', $campus->description());
    }

    /**
     * 測試更新校區時會記錄事件
     */
    public function test_updates_campus_with_recorded_events(): void
    {
        $campus = Campus::create(
            $this->name,
            $this->address,
            $this->phone,
            $this->email
        );

        // 清除之前的事件
        $campus->clearRecordedEvents();

        $campus->update(
            new CampusName('台北新校區'),
            $this->address,
            $this->phone,
            $this->email
        );

        $events = $campus->recordedEvents();
        
        $this->assertCount(1, $events);
        $this->assertEquals('campus.updated', $events[0]->getEventName());
    }

    /**
     * 測試已刪除的校區無法更新
     */
    public function test_cannot_update_deleted_campus(): void
    {
        $campus = Campus::create(
            $this->name,
            $this->address,
            $this->phone,
            $this->email
        );

        $campus->delete();

        $this->expectException(CampusCannotBeUpdatedException::class);

        $campus->update(
            new CampusName('台北新校區'),
            $this->address,
            $this->phone,
            $this->email
        );
    }

    /**
     * 測試刪除校區
     */
    public function test_can_delete_campus(): void
    {
        $campus = Campus::create(
            $this->name,
            $this->address,
            $this->phone,
            $this->email
        );

        $campus->delete();

        $this->assertEquals('deleted', $campus->status());
        $this->assertTrue($campus->isDeleted());
        $this->assertFalse($campus->isActive());
    }

    /**
     * 測試刪除校區時會記錄事件
     */
    public function test_deletes_campus_with_recorded_events(): void
    {
        $campus = Campus::create(
            $this->name,
            $this->address,
            $this->phone,
            $this->email
        );

        // 清除之前的事件
        $campus->clearRecordedEvents();

        $campus->delete();

        $events = $campus->recordedEvents();
        
        $this->assertCount(1, $events);
        $this->assertEquals('campus.deleted', $events[0]->getEventName());
    }

    /**
     * 測試已刪除的校區無法再次刪除
     */
    public function test_cannot_delete_already_deleted_campus(): void
    {
        $campus = Campus::create(
            $this->name,
            $this->address,
            $this->phone,
            $this->email
        );

        $campus->delete();

        $this->expectException(CampusCannotBeDeletedException::class);

        $campus->delete();
    }

    /**
     * 測試啟用校區
     */
    public function test_can_activate_campus(): void
    {
        $campus = Campus::create(
            $this->name,
            $this->address,
            $this->phone,
            $this->email
        );

        $campus->deactivate();
        $this->assertEquals('inactive', $campus->status());

        $campus->activate();
        $this->assertEquals('active', $campus->status());
        $this->assertTrue($campus->isActive());
    }

    /**
     * 測試停用校區
     */
    public function test_can_deactivate_campus(): void
    {
        $campus = Campus::create(
            $this->name,
            $this->address,
            $this->phone,
            $this->email
        );

        $campus->deactivate();

        $this->assertEquals('inactive', $campus->status());
        $this->assertFalse($campus->isActive());
    }

    /**
     * 測試已刪除的校區無法啟用
     */
    public function test_cannot_activate_deleted_campus(): void
    {
        $campus = Campus::create(
            $this->name,
            $this->address,
            $this->phone,
            $this->email
        );

        $campus->delete();

        $this->expectException(CampusCannotBeUpdatedException::class);

        $campus->activate();
    }

    /**
     * 測試已刪除的校區無法停用
     */
    public function test_cannot_deactivate_deleted_campus(): void
    {
        $campus = Campus::create(
            $this->name,
            $this->address,
            $this->phone,
            $this->email
        );

        $campus->delete();

        $this->expectException(CampusCannotBeUpdatedException::class);

        $campus->deactivate();
    }

    /**
     * 測試取得校區ID
     */
    public function test_can_get_campus_id(): void
    {
        $campus = Campus::create(
            $this->name,
            $this->address,
            $this->phone,
            $this->email
        );

        $this->assertNotNull($campus->id());
        $this->assertTrue($campus->id()->value() !== '');
    }
}
