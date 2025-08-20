<?php

namespace Modules\AttendanceManagement\Domain\ValueObjects;

use Modules\Shared\Domain\Exceptions\InvalidOperationException;

/**
 * 學生ID值物件
 */
class StudentId
{
    private int $value;

    public function __construct(int $value)
    {
        if ($value <= 0) {
            throw new InvalidOperationException('學生ID必須大於0');
        }

        $this->value = $value;
    }

    public function getValue(): int
    {
        return $this->value;
    }

    public function equals(StudentId $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return (string) $this->value;
    }
}
