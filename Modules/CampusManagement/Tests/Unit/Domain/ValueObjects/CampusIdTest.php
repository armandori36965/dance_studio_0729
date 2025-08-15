<?php

namespace Modules\CampusManagement\Tests\Unit\Domain\ValueObjects;

use Tests\TestCase;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;
use Modules\CampusManagement\Domain\Exceptions\InvalidCampusIdException;
use Illuminate\Support\Str;

/**
 * 校區ID值物件單元測試
 */
class CampusIdTest extends TestCase
{
    /**
     * 測試創建有效的校區ID
     */
    public function test_can_create_valid_campus_id(): void
    {
        $uuid = Str::uuid()->toString();
        $campusId = new CampusId($uuid);

        $this->assertEquals($uuid, $campusId->value());
        $this->assertEquals($uuid, (string) $campusId);
    }

    /**
     * 測試生成新的校區ID
     */
    public function test_can_generate_new_campus_id(): void
    {
        $campusId = CampusId::generate();

        $this->assertInstanceOf(CampusId::class, $campusId);
        $this->assertTrue(Str::isUuid($campusId->value()));
    }

    /**
     * 測試空字串會拋出異常
     */
    public function test_empty_string_throws_exception(): void
    {
        $this->expectException(InvalidCampusIdException::class);
        $this->expectExceptionMessage('校區ID不能為空');

        new CampusId('');
    }

    /**
     * 測試無效的UUID格式會拋出異常
     */
    public function test_invalid_uuid_format_throws_exception(): void
    {
        $this->expectException(InvalidCampusIdException::class);
        $this->expectExceptionMessage('校區ID格式無效');

        new CampusId('invalid-uuid');
    }

    /**
     * 測試比較兩個相等的校區ID
     */
    public function test_equals_returns_true_for_same_ids(): void
    {
        $uuid = Str::uuid()->toString();
        $campusId1 = new CampusId($uuid);
        $campusId2 = new CampusId($uuid);

        $this->assertTrue($campusId1->equals($campusId2));
    }

    /**
     * 測試比較兩個不相等的校區ID
     */
    public function test_equals_returns_false_for_different_ids(): void
    {
        $campusId1 = new CampusId(Str::uuid()->toString());
        $campusId2 = new CampusId(Str::uuid()->toString());

        $this->assertFalse($campusId1->equals($campusId2));
    }

    /**
     * 測試字串轉換
     */
    public function test_to_string_conversion(): void
    {
        $uuid = Str::uuid()->toString();
        $campusId = new CampusId($uuid);

        $this->assertEquals($uuid, (string) $campusId);
    }
}
