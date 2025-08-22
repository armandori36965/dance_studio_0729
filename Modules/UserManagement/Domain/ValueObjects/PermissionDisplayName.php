<?php

namespace Modules\UserManagement\Domain\ValueObjects;

use InvalidArgumentException;

class PermissionDisplayName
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
            throw new InvalidArgumentException('權限顯示名稱不能為空');
        }

        if (strlen($value) > 150) {
            throw new InvalidArgumentException('權限顯示名稱不能超過150個字符');
        }
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(PermissionDisplayName $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
