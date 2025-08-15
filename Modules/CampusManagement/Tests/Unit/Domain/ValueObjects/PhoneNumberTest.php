<?php

namespace Modules\CampusManagement\Tests\Unit\Domain\ValueObjects;

use Tests\TestCase;
use Modules\CampusManagement\Domain\ValueObjects\PhoneNumber;
use Modules\CampusManagement\Domain\Exceptions\InvalidPhoneNumberException;

/**
 * 電話號碼值物件單元測試
 */
class PhoneNumberTest extends TestCase
{
    /**
     * 測試有效的台灣市話號碼
     */
    public function test_valid_taiwan_landline_numbers(): void
    {
        $validNumbers = [
            '02-1234-5678',
            '03-1234-5678',
            '04-1234-5678',
            '05-1234-5678',
            '06-1234-5678',
            '07-1234-5678',
            '08-1234-5678',
            '0212345678',
            '0312345678',
            '0412345678',
            '0512345678',
            '0612345678',
            '0712345678',
            '0812345678',
        ];

        foreach ($validNumbers as $number) {
            $phoneNumber = new PhoneNumber($number);
            $this->assertEquals($number, $phoneNumber->value());
        }
    }

    /**
     * 測試有效的台灣手機號碼
     */
    public function test_valid_taiwan_mobile_numbers(): void
    {
        $validNumbers = [
            '0912-345-678',
            '0923-456-789',
            '0934-567-890',
            '0945-678-901',
            '0956-789-012',
            '0967-890-123',
            '0978-901-234',
            '0989-012-345',
            '0912345678',
            '0923456789',
            '0934567890',
            '0945678901',
            '0956789012',
            '0967890123',
            '0978901234',
            '0989012345',
        ];

        foreach ($validNumbers as $number) {
            $phoneNumber = new PhoneNumber($number);
            $this->assertEquals($number, $phoneNumber->value());
        }
    }

    /**
     * 測試有效的國際格式號碼
     */
    public function test_valid_international_numbers(): void
    {
        $validNumbers = [
            '+886912345678',
            '+886212345678',
            '+886312345678',
            '+886412345678',
            '+886512345678',
            '+886612345678',
            '+886712345678',
            '+886812345678',
        ];

        foreach ($validNumbers as $number) {
            $phoneNumber = new PhoneNumber($number);
            $this->assertEquals($number, $phoneNumber->value());
        }
    }

    /**
     * 測試無效的電話號碼
     */
    public function test_invalid_phone_numbers(): void
    {
        $invalidNumbers = [
            '', // 空字串
            '   ', // 只有空白
            '123', // 太短
            '123456789012345', // 太長
            '01-1234-5678', // 無效區碼
            '09-123-456', // 手機號碼格式錯誤
            'abc-def-ghij', // 包含字母
            '02@1234#5678', // 包含特殊字符
            '+1-555-123-4567', // 非台灣國際碼
            '+86-138-1234-5678', // 中國號碼
        ];

        foreach ($invalidNumbers as $number) {
            $this->expectException(InvalidPhoneNumberException::class);
            new PhoneNumber($number);
        }
    }

    /**
     * 測試電話號碼格式化
     */
    public function test_phone_number_formatting(): void
    {
        $testCases = [
            // 手機號碼格式化
            ['0912345678', '0912-345-678'],
            ['0923456789', '0923-456-789'],
            
            // 市話格式化
            ['0212345678', '02-1234-5678'],
            ['0312345678', '03-1234-5678'],
            ['0412345678', '04-1234-5678'],
            ['0512345678', '05-1234-5678'],
            ['0612345678', '06-1234-5678'],
            ['0712345678', '07-1234-5678'],
            ['0812345678', '08-1234-5678'],
        ];

        foreach ($testCases as [$input, $expected]) {
            $phoneNumber = new PhoneNumber($input);
            $this->assertEquals($expected, $phoneNumber->formatted());
        }
    }

    /**
     * 測試國際格式轉換
     */
    public function test_international_format_conversion(): void
    {
        $testCases = [
            ['0912345678', '+886912345678'],
            ['0212345678', '+886212345678'],
            ['0312345678', '+886312345678'],
        ];

        foreach ($testCases as [$input, $expected]) {
            $phoneNumber = new PhoneNumber($input);
            $this->assertEquals($expected, $phoneNumber->internationalFormat());
        }
    }

    /**
     * 測試電話號碼比較
     */
    public function test_phone_number_equality(): void
    {
        // 相同號碼的不同格式應該相等
        $phone1 = new PhoneNumber('0912-345-678');
        $phone2 = new PhoneNumber('0912345678');
        
        $this->assertTrue($phone1->equals($phone2));
        
        // 不同號碼應該不相等
        $phone3 = new PhoneNumber('0923-456-789');
        $this->assertFalse($phone1->equals($phone3));
    }

    /**
     * 測試空白字符處理
     */
    public function test_whitespace_handling(): void
    {
        $testCases = [
            [' 0912 345 678 ', '0912 345 678'],
            [' 02 1234 5678 ', '02 1234 5678'],
        ];

        foreach ($testCases as [$input, $expected]) {
            $phoneNumber = new PhoneNumber($input);
            $this->assertEquals($expected, $phoneNumber->value());
        }
    }

    /**
     * 測試括號格式
     */
    public function test_parentheses_format(): void
    {
        $validNumbers = [
            '(02)1234-5678',
            '(03)1234-5678',
            '(04)1234-5678',
            '(05)1234-5678',
            '(06)1234-5678',
            '(07)1234-5678',
            '(08)1234-5678',
            '(0912)345-678',
            '(0923)456-789',
        ];

        foreach ($validNumbers as $number) {
            $phoneNumber = new PhoneNumber($number);
            $this->assertEquals($number, $phoneNumber->value());
        }
    }

    /**
     * 測試異常訊息
     */
    public function test_exception_messages(): void
    {
        try {
            new PhoneNumber('');
            $this->fail('應該拋出異常');
        } catch (InvalidPhoneNumberException $e) {
            $this->assertEquals('電話號碼不能為空', $e->getMessage());
            $this->assertEquals('INVALID_PHONE_NUMBER', $e->getErrorCode());
        }

        try {
            new PhoneNumber('abc-def-ghij');
            $this->fail('應該拋出異常');
        } catch (InvalidPhoneNumberException $e) {
            $this->assertEquals('電話號碼包含非法字符', $e->getMessage());
            $this->assertEquals('INVALID_PHONE_NUMBER', $e->getErrorCode());
        }

        try {
            new PhoneNumber('123');
            $this->fail('應該拋出異常');
        } catch (InvalidPhoneNumberException $e) {
            $this->assertStringContainsString('電話號碼格式無效', $e->getMessage());
            $this->assertEquals('INVALID_PHONE_NUMBER', $e->getErrorCode());
        }
    }
}
