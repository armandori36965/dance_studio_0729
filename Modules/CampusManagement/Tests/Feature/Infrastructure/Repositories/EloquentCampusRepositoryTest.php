<?php

namespace Modules\CampusManagement\Tests\Feature\Infrastructure\Repositories;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\CampusManagement\Infrastructure\Repositories\EloquentCampusRepository;
use Modules\CampusManagement\Domain\Entities\Campus;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;
use Modules\CampusManagement\Domain\ValueObjects\CampusName;
use Modules\CampusManagement\Domain\ValueObjects\Address;
use Modules\CampusManagement\Domain\ValueObjects\PhoneNumber;
use Modules\CampusManagement\Domain\ValueObjects\Email;
use Modules\CampusManagement\Infrastructure\Models\Campus as CampusModel;

/**
 * Eloquent校區儲存庫功能測試
 */
class EloquentCampusRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private EloquentCampusRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new EloquentCampusRepository();
    }

    /**
     * 測試保存校區
     */
    public function test_can_save_campus(): void
    {
        $campus = Campus::create(
            new CampusName('台北校區'),
            new Address('台北市信義區信義路五段7號'),
            new PhoneNumber('0223456789'),
            new Email('taipei@dance.com'),
            '台北主要校區'
        );

        $this->repository->save($campus);

        $this->assertDatabaseHas('campuses', [
            'id' => $campus->id()->value(),
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區',
            'status' => 'active'
        ]);
    }

    /**
     * 測試根據ID查找校區
     */
    public function test_can_find_campus_by_id(): void
    {
        $campus = Campus::create(
            new CampusName('台北校區'),
            new Address('台北市信義區信義路五段7號'),
            new PhoneNumber('0223456789'),
            new Email('taipei@dance.com')
        );

        $this->repository->save($campus);

        $foundCampus = $this->repository->findById($campus->id());

        $this->assertNotNull($foundCampus);
        $this->assertEquals($campus->id()->value(), $foundCampus->id()->value());
        $this->assertEquals($campus->name()->value(), $foundCampus->name()->value());
        $this->assertEquals($campus->address()->value(), $foundCampus->address()->value());
        $this->assertEquals($campus->phone()->value(), $foundCampus->phone()->value());
        $this->assertEquals($campus->email()->value(), $foundCampus->email()->value());
    }

    /**
     * 測試查找不存在的校區
     */
    public function test_returns_null_for_nonexistent_campus(): void
    {
        $campusId = CampusId::generate();
        $foundCampus = $this->repository->findById($campusId);

        $this->assertNull($foundCampus);
    }

    /**
     * 測試根據名稱查找校區
     */
    public function test_can_find_campus_by_name(): void
    {
        $campus = Campus::create(
            new CampusName('台北校區'),
            new Address('台北市信義區信義路五段7號'),
            new PhoneNumber('0223456789'),
            new Email('taipei@dance.com')
        );

        $this->repository->save($campus);

        $foundCampus = $this->repository->findByName(new CampusName('台北校區'));

        $this->assertNotNull($foundCampus);
        $this->assertEquals($campus->id()->value(), $foundCampus->id()->value());
    }

    /**
     * 測試查找所有活躍校區
     */
    public function test_can_find_all_active_campuses(): void
    {
        // 創建活躍校區
        $activeCampus1 = Campus::create(
            new CampusName('台北校區'),
            new Address('台北市信義區信義路五段7號'),
            new PhoneNumber('0223456789'),
            new Email('taipei@dance.com')
        );

        $activeCampus2 = Campus::create(
            new CampusName('台中校區'),
            new Address('台中市西區台灣大道二段2號'),
            new PhoneNumber('0423456789'),
            new Email('taichung@dance.com')
        );

        // 創建停用校區
        $inactiveCampus = Campus::create(
            new CampusName('高雄校區'),
            new Address('高雄市前金區中正路1號'),
            new PhoneNumber('0723456789'),
            new Email('kaohsiung@dance.com')
        );
        $inactiveCampus->deactivate();

        $this->repository->save($activeCampus1);
        $this->repository->save($activeCampus2);
        $this->repository->save($inactiveCampus);

        $activeCampuses = $this->repository->findAllActive();

        $this->assertCount(2, $activeCampuses);
        $this->assertTrue($activeCampuses[0]->isActive());
        $this->assertTrue($activeCampuses[1]->isActive());
    }

    /**
     * 測試查找所有校區（包含已刪除）
     */
    public function test_can_find_all_campuses_including_deleted(): void
    {
        // 創建活躍校區
        $activeCampus = Campus::create(
            new CampusName('台北校區'),
            new Address('台北市信義區信義路五段7號'),
            new PhoneNumber('0223456789'),
            new Email('taipei@dance.com')
        );

        // 創建已刪除校區
        $deletedCampus = Campus::create(
            new CampusName('台中校區'),
            new Address('台中市西區台灣大道二段2號'),
            new PhoneNumber('0423456789'),
            new Email('taichung@dance.com')
        );
        $deletedCampus->delete();

        $this->repository->save($activeCampus);
        $this->repository->save($deletedCampus);

        $allCampuses = $this->repository->findAll();

        $this->assertCount(2, $allCampuses);
    }

    /**
     * 測試檢查校區名稱是否存在
     */
    public function test_can_check_if_campus_name_exists(): void
    {
        $campus = Campus::create(
            new CampusName('台北校區'),
            new Address('台北市信義區信義路五段7號'),
            new PhoneNumber('0223456789'),
            new Email('taipei@dance.com')
        );

        $this->repository->save($campus);

        $this->assertTrue($this->repository->existsByName(new CampusName('台北校區')));
        $this->assertFalse($this->repository->existsByName(new CampusName('台中校區')));
    }

    /**
     * 測試檢查校區名稱是否存在（排除指定ID）
     */
    public function test_can_check_if_campus_name_exists_excluding_id(): void
    {
        $campus1 = Campus::create(
            new CampusName('台北校區'),
            new Address('台北市信義區信義路五段7號'),
            new PhoneNumber('0223456789'),
            new Email('taipei@dance.com')
        );

        $campus2 = Campus::create(
            new CampusName('台中校區'),
            new Address('台中市西區台灣大道二段2號'),
            new PhoneNumber('0423456789'),
            new Email('taichung@dance.com')
        );

        $this->repository->save($campus1);
        $this->repository->save($campus2);

        // 檢查排除campus1後，台北校區名稱是否還存在
        $this->assertFalse($this->repository->existsByName(new CampusName('台北校區'), $campus1->id()));
        $this->assertTrue($this->repository->existsByName(new CampusName('台中校區'), $campus1->id()));
    }

    /**
     * 測試刪除校區
     */
    public function test_can_delete_campus(): void
    {
        $campus = Campus::create(
            new CampusName('台北校區'),
            new Address('台北市信義區信義路五段7號'),
            new PhoneNumber('0223456789'),
            new Email('taipei@dance.com')
        );

        $this->repository->save($campus);

        $this->repository->delete($campus->id());

        $this->assertDatabaseMissing('campuses', [
            'id' => $campus->id()->value()
        ]);
    }

    /**
     * 測試更新校區
     */
    public function test_can_update_campus(): void
    {
        $campus = Campus::create(
            new CampusName('台北校區'),
            new Address('台北市信義區信義路五段7號'),
            new PhoneNumber('0223456789'),
            new Email('taipei@dance.com')
        );

        $this->repository->save($campus);

        // 更新校區
        $campus->update(
            new CampusName('台北東區校區'),
            new Address('台北市大安區忠孝東路四段1號'),
            new PhoneNumber('0223456788'),
            new Email('taipei-east@dance.com'),
            '台北東區分校'
        );

        $this->repository->save($campus);

        $updatedCampus = $this->repository->findById($campus->id());

        $this->assertNotNull($updatedCampus);
        $this->assertEquals('台北東區校區', $updatedCampus->name()->value());
        $this->assertEquals('台北市大安區忠孝東路四段1號', $updatedCampus->address()->value());
        $this->assertEquals('0223456788', $updatedCampus->phone()->value());
        $this->assertEquals('taipei-east@dance.com', $updatedCampus->email()->value());
        $this->assertEquals('台北東區分校', $updatedCampus->description());
    }
}
