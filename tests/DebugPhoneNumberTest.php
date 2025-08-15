<?php

namespace Tests;

use Tests\TestCase;
use Modules\CampusManagement\Domain\ValueObjects\PhoneNumber;
use Modules\CampusManagement\Domain\Exceptions\InvalidPhoneNumberException;

class DebugPhoneNumberTest extends TestCase
{
    public function test_debug_phone_number(): void
    {
        try {
            $phoneNumber = new PhoneNumber('0223456789');
            echo "電話號碼驗證成功: " . $phoneNumber->value() . "\n";
            echo "格式化後: " . $phoneNumber->formatted() . "\n";
            $this->assertTrue(true);
        } catch (InvalidPhoneNumberException $e) {
            echo "電話號碼驗證失敗: " . $e->getMessage() . "\n";
            $this->fail($e->getMessage());
        }
    }
}
