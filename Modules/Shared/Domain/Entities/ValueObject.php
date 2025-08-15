<?php

namespace Modules\Shared\Domain\Entities;

/**
 * 值物件基類
 * 所有值物件都應該繼承此類
 */
abstract class ValueObject
{
    /**
     * 比較兩個值物件是否相等
     */
    abstract public function equals(ValueObject $other): bool;

    /**
     * 獲取值物件的字串表示
     */
    abstract public function toString(): string;

    /**
     * 獲取值物件的陣列表示
     */
    abstract public function toArray(): array;
}
