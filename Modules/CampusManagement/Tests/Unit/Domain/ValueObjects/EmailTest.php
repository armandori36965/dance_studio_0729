<?php

namespace Modules\CampusManagement\Tests\Unit\Domain\ValueObjects;

use Tests\TestCase;
use Modules\CampusManagement\Domain\ValueObjects\Email;
use Modules\CampusManagement\Domain\Exceptions\InvalidEmailException;

/**
 * Email值物件單元測試
 */
class EmailTest extends TestCase
{
    /**
     * 測試創建有效的Email
     */
    public function test_can_create_valid_email(): void
    {
        $email = new Email('test@example.com');

        $this->assertEquals('test@example.com', $email->value());
        $this->assertEquals('test@example.com', (string) $email);
    }

    /**
     * 測試自動轉換為小寫
     */
    public function test_automatically_converts_to_lowercase(): void
    {
        $email = new Email('TEST@EXAMPLE.COM');

        $this->assertEquals('test@example.com', $email->value());
    }

    /**
     * 測試自動去除前後空格
     */
    public function test_automatically_trims_whitespace(): void
    {
        $email = new Email('  test@example.com  ');

        $this->assertEquals('test@example.com', $email->value());
    }

    /**
     * 測試空字串會拋出異常
     */
    public function test_empty_string_throws_exception(): void
    {
        $this->expectException(InvalidEmailException::class);
        $this->expectExceptionMessage('Email不能為空');

        new Email('');
    }

    /**
     * 測試無效的Email格式會拋出異常
     */
    public function test_invalid_email_format_throws_exception(): void
    {
        $this->expectException(InvalidEmailException::class);
        $this->expectExceptionMessage('Email格式無效');

        new Email('invalid-email');
    }

    /**
     * 測試太長的Email會拋出異常
     */
    public function test_too_long_email_throws_exception(): void
    {
        $longEmail = str_repeat('a', 250) . '@example.com';
        
        $this->expectException(InvalidEmailException::class);
        $this->expectExceptionMessage('Email不能超過255個字符');

        new Email($longEmail);
    }

    /**
     * 測試比較兩個相等的Email
     */
    public function test_equals_returns_true_for_same_emails(): void
    {
        $email1 = new Email('test@example.com');
        $email2 = new Email('test@example.com');

        $this->assertTrue($email1->equals($email2));
    }

    /**
     * 測試比較兩個不相等的Email
     */
    public function test_equals_returns_false_for_different_emails(): void
    {
        $email1 = new Email('test1@example.com');
        $email2 = new Email('test2@example.com');

        $this->assertFalse($email1->equals($email2));
    }

    /**
     * 測試字串轉換
     */
    public function test_to_string_conversion(): void
    {
        $email = new Email('test@example.com');

        $this->assertEquals('test@example.com', (string) $email);
    }

    /**
     * 測試取得Email域名
     */
    public function test_can_get_domain(): void
    {
        $email = new Email('test@example.com');

        $this->assertEquals('example.com', $email->domain());
    }

    /**
     * 測試取得Email用戶名
     */
    public function test_can_get_username(): void
    {
        $email = new Email('test@example.com');

        $this->assertEquals('test', $email->username());
    }

    /**
     * 測試複雜的Email格式
     */
    public function test_complex_email_formats(): void
    {
        // 測試帶有加號的Email
        $email1 = new Email('test+tag@example.com');
        $this->assertEquals('test+tag@example.com', $email1->value());
        $this->assertEquals('example.com', $email1->domain());
        $this->assertEquals('test+tag', $email1->username());

        // 測試帶有底線的Email
        $email2 = new Email('test_user@example.com');
        $this->assertEquals('test_user@example.com', $email2->value());
        $this->assertEquals('example.com', $email2->domain());
        $this->assertEquals('test_user', $email2->username());
    }
}
