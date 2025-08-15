<?php

namespace Modules\CampusManagement\Tests\Unit\Domain\ValueObjects;

use Tests\TestCase;
use Modules\CampusManagement\Domain\ValueObjects\CampusName;
use Modules\CampusManagement\Domain\Exceptions\InvalidCampusNameException;

/**
 * 校區名稱值物件單元測試
 */
class CampusNameTest extends TestCase
{
    /**
     * 測試創建有效的校區名稱
     */
    public function test_can_create_valid_campus_name(): void
    {
        $name = '台北校區';
        $campusName = new CampusName($name);

        $this->assertEquals($name, $campusName->value());
        $this->assertEquals($name, (string) $campusName);
    }

    /**
     * 測試自動去除前後空格
     */
    public function test_automatically_trims_whitespace(): void
    {
        $campusName = new CampusName('  台北校區  ');

        $this->assertEquals('台北校區', $campusName->value());
    }

    /**
     * 測試空字串會拋出異常
     */
    public function test_empty_string_throws_exception(): void
    {
        $this->expectException(InvalidCampusNameException::class);
        $this->expectExceptionMessage('校區名稱不能為空');

        new CampusName('');
    }

    /**
     * 測試只有空格會拋出異常
     */
    public function test_whitespace_only_throws_exception(): void
    {
        $this->expectException(InvalidCampusNameException::class);
        $this->expectExceptionMessage('校區名稱不能為空');

        new CampusName('   ');
    }

    /**
     * 測試名稱太短會拋出異常
     */
    public function test_too_short_name_throws_exception(): void
    {
        $this->expectException(InvalidCampusNameException::class);
        $this->expectExceptionMessage('校區名稱不能少於2個字符');

        new CampusName('A');
    }

    /**
     * 測試名稱太長會拋出異常
     */
    public function test_too_long_name_throws_exception(): void
    {
        $longName = str_repeat('A', 101);
        
        $this->expectException(InvalidCampusNameException::class);
        $this->expectExceptionMessage('校區名稱不能超過100個字符');

        new CampusName($longName);
    }

    /**
     * 測試比較兩個相等的校區名稱
     */
    public function test_equals_returns_true_for_same_names(): void
    {
        $campusName1 = new CampusName('台北校區');
        $campusName2 = new CampusName('台北校區');

        $this->assertTrue($campusName1->equals($campusName2));
    }

    /**
     * 測試比較兩個不相等的校區名稱
     */
    public function test_equals_returns_false_for_different_names(): void
    {
        $campusName1 = new CampusName('台北校區');
        $campusName2 = new CampusName('台中校區');

        $this->assertFalse($campusName1->equals($campusName2));
    }

    /**
     * 測試字串轉換
     */
    public function test_to_string_conversion(): void
    {
        $name = '台北校區';
        $campusName = new CampusName($name);

        $this->assertEquals($name, (string) $campusName);
    }
}
