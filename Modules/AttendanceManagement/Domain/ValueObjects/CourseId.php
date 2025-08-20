<?php

namespace Modules\AttendanceManagement\Domain\ValueObjects;

use Modules\Shared\Domain\Exceptions\InvalidOperationException;

/**
 * 課程ID值物件
 */
class CourseId
{
    private int $value;

    public function __construct(int $value)
    {
        if ($value <= 0) {
            throw new InvalidOperationException('課程ID必須大於0');
        }

        $this->value = $value;
    }

    public function getValue(): int
    {
        return $this->value;
    }

    public function equals(CourseId $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return (string) $this->value;
    }
}
