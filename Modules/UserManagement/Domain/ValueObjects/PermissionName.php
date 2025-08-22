<?php

namespace Modules\UserManagement\Domain\ValueObjects;

use InvalidArgumentException;

class PermissionName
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
            throw new InvalidArgumentException('權限名稱不能為空');
        }

        if (strlen($value) > 100) {
            throw new InvalidArgumentException('權限名稱不能超過100個字符');
        }

        if (!preg_match('/^[a-zA-Z0-9._-]+$/', $value)) {
            throw new InvalidArgumentException('權限名稱只能包含字母、數字、點、下劃線和連字符');
        }
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(PermissionName $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
