<?php

namespace Modules\UserManagement\Domain\ValueObjects;

use InvalidArgumentException;

class RoleDisplayName
{
    private string $value;

    public function __construct(string $value)
    {
        $this->validate($value);
        $this->value = $value;
    }

    private function validate(string $value): void
    {
        if (empty($value)) {
            throw new InvalidArgumentException('角色顯示名稱不能為空');
        }

        if (strlen($value) > 100) {
            throw new InvalidArgumentException('角色顯示名稱不能超過100個字符');
        }
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(RoleDisplayName $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
