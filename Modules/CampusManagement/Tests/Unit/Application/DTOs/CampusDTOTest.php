<?php

namespace Modules\CampusManagement\Tests\Unit\Application\DTOs;

use Tests\TestCase;
use Modules\CampusManagement\Application\DTOs\CampusDTO;
use Modules\CampusManagement\Domain\Entities\Campus;
use Modules\CampusManagement\Domain\ValueObjects\CampusName;
use Modules\CampusManagement\Domain\ValueObjects\Address;
use Modules\CampusManagement\Domain\ValueObjects\PhoneNumber;
use Modules\CampusManagement\Domain\ValueObjects\Email;

/**
 * 校區DTO單元測試
 */
class CampusDTOTest extends TestCase
{
    private Campus $campus;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->campus = Campus::create(
            new CampusName('台北校區'),
            new Address('台北市信義區信義路五段7號'),
            new PhoneNumber('0223456789'),
            new Email('taipei@dance.com'),
            '台北主要校區'
        );
    }

    /**
     * 測試從實體創建DTO
     */
    public function test_can_create_dto_from_entity(): void
    {
        $dto = CampusDTO::fromEntity($this->campus);

        $this->assertInstanceOf(CampusDTO::class, $dto);
        $this->assertEquals($this->campus->id()->value(), $dto->id);
        $this->assertEquals($this->campus->name()->value(), $dto->name);
        $this->assertEquals($this->campus->address()->value(), $dto->address);
        $this->assertEquals($this->campus->phone()->value(), $dto->phone);
        $this->assertEquals($this->campus->email()->value(), $dto->email);
        $this->assertEquals($this->campus->description(), $dto->description);
        $this->assertEquals($this->campus->status(), $dto->status);
        $this->assertEquals($this->campus->createdAt()->format('Y-m-d H:i:s'), $dto->createdAt);
        $this->assertEquals($this->campus->updatedAt()->format('Y-m-d H:i:s'), $dto->updatedAt);
    }

    /**
     * 測試從沒有描述的實體創建DTO
     */
    public function test_can_create_dto_from_entity_without_description(): void
    {
        $campus = Campus::create(
            new CampusName('台北校區'),
            new Address('台北市信義區信義路五段7號'),
            new PhoneNumber('0223456789'),
            new Email('taipei@dance.com')
        );

        $dto = CampusDTO::fromEntity($campus);

        $this->assertNull($dto->description);
    }

    /**
     * 測試轉換為陣列
     */
    public function test_can_convert_to_array(): void
    {
        $dto = CampusDTO::fromEntity($this->campus);
        $array = $dto->toArray();

        $this->assertIsArray($array);
        $this->assertEquals($dto->id, $array['id']);
        $this->assertEquals($dto->name, $array['name']);
        $this->assertEquals($dto->address, $array['address']);
        $this->assertEquals($dto->phone, $array['phone']);
        $this->assertEquals($dto->email, $array['email']);
        $this->assertEquals($dto->description, $array['description']);
        $this->assertEquals($dto->status, $array['status']);
        $this->assertEquals($dto->createdAt, $array['created_at']);
        $this->assertEquals($dto->updatedAt, $array['updated_at']);
    }

    /**
     * 測試DTO是不可變的
     */
    public function test_dto_is_immutable(): void
    {
        $dto = CampusDTO::fromEntity($this->campus);

        // 驗證所有屬性都是 readonly
        $reflection = new \ReflectionClass($dto);
        foreach ($reflection->getProperties() as $property) {
            $this->assertTrue($property->isReadOnly());
        }
    }

    /**
     * 測試直接創建DTO
     */
    public function test_can_create_dto_directly(): void
    {
        $dto = new CampusDTO(
            'test-id',
            '台北校區',
            '台北市信義區信義路五段7號',
            '0223456789',
            'taipei@dance.com',
            '台北主要校區',
            'active',
            '2024-01-01 00:00:00',
            '2024-01-01 00:00:00'
        );

        $this->assertEquals('test-id', $dto->id);
        $this->assertEquals('台北校區', $dto->name);
        $this->assertEquals('台北市信義區信義路五段7號', $dto->address);
        $this->assertEquals('0223456789', $dto->phone);
        $this->assertEquals('taipei@dance.com', $dto->email);
        $this->assertEquals('台北主要校區', $dto->description);
        $this->assertEquals('active', $dto->status);
        $this->assertEquals('2024-01-01 00:00:00', $dto->createdAt);
        $this->assertEquals('2024-01-01 00:00:00', $dto->updatedAt);
    }
}
