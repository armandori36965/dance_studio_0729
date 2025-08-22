<?php

namespace Modules\UserManagement\Domain\ValueObjects;

use Modules\Shared\Domain\ValueObjects\ValueObject;

/**
 * 權限 ID 值物件
 */
class PermissionId extends ValueObject
{
    public function __construct(private readonly int $value)
    {
        if ($value <= 0) {
            throw new \InvalidArgumentException('權限 ID 必須大於 0');
        }
    }

    public function value(): int
    {
        return $this->value;
    }

    public function equals(?ValueObject $other): bool
    {
        if (!$other instanceof self) {
            return false;
        }

        return $this->value === $other->value;
    }

    public function toString(): string
    {
        return (string) $this->value;
    }
}
