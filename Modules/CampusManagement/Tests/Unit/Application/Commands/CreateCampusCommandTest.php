<?php

namespace Modules\CampusManagement\Tests\Unit\Application\Commands;

use Tests\TestCase;
use Modules\CampusManagement\Application\Commands\CreateCampusCommand;
use Modules\CampusManagement\Domain\ValueObjects\CampusName;
use Modules\CampusManagement\Domain\ValueObjects\Address;
use Modules\CampusManagement\Domain\ValueObjects\PhoneNumber;
use Modules\CampusManagement\Domain\ValueObjects\Email;

/**
 * 創建校區命令單元測試
 */
class CreateCampusCommandTest extends TestCase
{
    /**
     * 測試創建命令
     */
    public function test_can_create_command(): void
    {
        $name = new CampusName('台北校區');
        $address = new Address('台北市信義區信義路五段7號');
        $phone = new PhoneNumber('0223456789');
        $email = new Email('taipei@dance.com');
        $description = '台北主要校區';

        $command = new CreateCampusCommand(
            $name,
            $address,
            $phone,
            $email,
            $description
        );

        $this->assertSame($name, $command->name);
        $this->assertSame($address, $command->address);
        $this->assertSame($phone, $command->phone);
        $this->assertSame($email, $command->email);
        $this->assertSame($description, $command->description);
    }

    /**
     * 測試創建命令時不提供描述
     */
    public function test_can_create_command_without_description(): void
    {
        $name = new CampusName('台北校區');
        $address = new Address('台北市信義區信義路五段7號');
        $phone = new PhoneNumber('0223456789');
        $email = new Email('taipei@dance.com');

        $command = new CreateCampusCommand(
            $name,
            $address,
            $phone,
            $email
        );

        $this->assertSame($name, $command->name);
        $this->assertSame($address, $command->address);
        $this->assertSame($phone, $command->phone);
        $this->assertSame($email, $command->email);
        $this->assertNull($command->description);
    }

    /**
     * 測試命令是不可變的
     */
    public function test_command_is_immutable(): void
    {
        $name = new CampusName('台北校區');
        $address = new Address('台北市信義區信義路五段7號');
        $phone = new PhoneNumber('0223456789');
        $email = new Email('taipei@dance.com');

        $command = new CreateCampusCommand(
            $name,
            $address,
            $phone,
            $email
        );

        // 驗證所有屬性都是 readonly
        $reflection = new \ReflectionClass($command);
        foreach ($reflection->getProperties() as $property) {
            $this->assertTrue($property->isReadOnly());
        }
    }
}
