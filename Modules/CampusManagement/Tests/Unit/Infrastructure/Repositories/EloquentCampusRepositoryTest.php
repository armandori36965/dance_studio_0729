<?php

namespace Modules\CampusManagement\Tests\Unit\Infrastructure\Repositories;

use Tests\TestCase;
use Modules\CampusManagement\Infrastructure\Repositories\EloquentCampusRepository;
use Modules\CampusManagement\Infrastructure\Models\Campus as CampusModel;
use Modules\CampusManagement\Domain\Entities\Campus;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;
use Modules\CampusManagement\Domain\ValueObjects\CampusName;
use Modules\CampusManagement\Domain\ValueObjects\Address;
use Modules\CampusManagement\Domain\ValueObjects\PhoneNumber;
use Modules\CampusManagement\Domain\ValueObjects\Email;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Eloquent校區儲存庫單元測試
 */
class EloquentCampusRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private EloquentCampusRepository $repository;
    private CampusName $name;
    private Address $address;
    private PhoneNumber $phone;
    private Email $email;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->repository = new EloquentCampusRepository();
        $this->name = new CampusName('台北校區');
        $this->address = new Address('台北市信義區信義路五段7號');
        $this->phone = new PhoneNumber('0223456789');
        $this->email = new Email('taipei@dance.com');
    }

    /**
     * 測試根據ID查找校區
     */
    public function test_can_find_campus_by_id(): void
    {
        // 創建測試資料
        $campusModel = CampusModel::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區',
            'status' => 'active'
        ]);

        $campusId = new CampusId('550e8400-e29b-41d4-a716-446655440000');
        $campus = $this->repository->findById($campusId);

        $this->assertInstanceOf(Campus::class, $campus);
        $this->assertEquals('台北校區', $campus->name()->value());
        $this->assertEquals('台北市信義區信義路五段7號', $campus->address()->value());
        $this->assertEquals('0223456789', $campus->phone()->value());
        $this->assertEquals('taipei@dance.com', $campus->email()->value());
        $this->assertEquals('台北主要校區', $campus->description());
        $this->assertEquals('active', $campus->status());
    }

    /**
     * 測試查找不存在的校區返回null
     */
    public function test_find_by_id_returns_null_for_nonexistent_campus(): void
    {
        $campusId = new CampusId('550e8400-e29b-41d4-a716-446655440000');
        $campus = $this->repository->findById($campusId);

        $this->assertNull($campus);
    }

    /**
     * 測試根據名稱查找校區
     */
    public function test_can_find_campus_by_name(): void
    {
        // 創建測試資料
        CampusModel::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'status' => 'active'
        ]);

        $campus = $this->repository->findByName($this->name);

        $this->assertInstanceOf(Campus::class, $campus);
        $this->assertEquals('台北校區', $campus->name()->value());
    }

    /**
     * 測試查找所有活躍校區
     */
    public function test_can_find_all_active_campuses(): void
    {
        // 創建測試資料
        CampusModel::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'status' => 'active'
        ]);

        CampusModel::create([
            'id' => '550e8400-e29b-41d4-a716-446655440001',
            'name' => '台中校區',
            'address' => '台中市西區精誠路1號',
            'phone' => '0423456789',
            'email' => 'taichung@dance.com',
            'status' => 'inactive'
        ]);

        CampusModel::create([
            'id' => '550e8400-e29b-41d4-a716-446655440002',
            'name' => '高雄校區',
            'address' => '高雄市前金區中正路1號',
            'phone' => '0723456789',
            'email' => 'kaohsiung@dance.com',
            'status' => 'active'
        ]);

        $campuses = $this->repository->findAllActive();

        $this->assertCount(2, $campuses);
        $this->assertEquals('台北校區', $campuses[0]->name()->value());
        $this->assertEquals('高雄校區', $campuses[1]->name()->value());
    }

    /**
     * 測試查找所有校區（包含已刪除）
     */
    public function test_can_find_all_campuses_including_deleted(): void
    {
        // 創建測試資料
        CampusModel::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'status' => 'active'
        ]);

        CampusModel::create([
            'id' => '550e8400-e29b-41d4-a716-446655440001',
            'name' => '台中校區',
            'address' => '台中市西區精誠路1號',
            'phone' => '0423456789',
            'email' => 'taichung@dance.com',
            'status' => 'deleted'
        ]);

        $campuses = $this->repository->findAll();

        $this->assertCount(2, $campuses);
    }

    /**
     * 測試保存校區
     */
    public function test_can_save_campus(): void
    {
        $campus = Campus::create(
            $this->name,
            $this->address,
            $this->phone,
            $this->email,
            '台北主要校區'
        );

        $this->repository->save($campus);

        $this->assertDatabaseHas('campuses', [
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區',
            'status' => 'active'
        ]);
    }

    /**
     * 測試刪除校區
     */
    public function test_can_delete_campus(): void
    {
        // 創建測試資料
        CampusModel::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'status' => 'active'
        ]);

        $campusId = new CampusId('550e8400-e29b-41d4-a716-446655440000');
        $this->repository->delete($campusId);

        $this->assertDatabaseMissing('campuses', [
            'id' => '550e8400-e29b-41d4-a716-446655440000'
        ]);
    }

    /**
     * 測試檢查校區名稱是否存在
     */
    public function test_can_check_if_campus_name_exists(): void
    {
        // 創建測試資料
        CampusModel::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'status' => 'active'
        ]);

        $existingName = new CampusName('台北校區');
        $nonExistingName = new CampusName('台中校區');

        $this->assertTrue($this->repository->existsByName($existingName));
        $this->assertFalse($this->repository->existsByName($nonExistingName));
    }

    /**
     * 測試檢查校區名稱是否存在（排除指定ID）
     */
    public function test_can_check_if_campus_name_exists_excluding_id(): void
    {
        // 創建測試資料
        CampusModel::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'status' => 'active'
        ]);

        CampusModel::create([
            'id' => '550e8400-e29b-41d4-a716-446655440001',
            'name' => '台北校區',
            'address' => '台北市大安區忠孝東路四段1號',
            'phone' => '0223456788',
            'email' => 'taipei2@dance.com',
            'status' => 'active'
        ]);

        $name = new CampusName('台北校區');
        $excludeId = new CampusId('550e8400-e29b-41d4-a716-446655440000');

        // 排除第一個ID後，應該還存在第二個同名校區
        $this->assertTrue($this->repository->existsByName($name, $excludeId));
    }
}
