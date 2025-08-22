<?php

namespace Modules\Shared\Domain\ValueObjects;

/**
 * 值物件基類
 *
 * 領域驅動設計 (DDD) 中的值物件概念
 * 不可變的物件，由其屬性值定義
 */
abstract class ValueObject
{
    /**
     * 檢查兩個值物件是否相等
     *
     * 值物件的相等性由其屬性值決定
     */
    public function equals(?ValueObject $other): bool
    {
        if ($other === null) {
            return false;
        }

        if (get_class($this) !== get_class($other)) {
            return false;
        }

        return $this->value() === $other->value();
    }

    /**
     * 取得值物件的值
     *
     * 子類必須實作此方法
     */
    abstract public function value(): mixed;

    /**
     * 取得值物件的字串表示
     */
    public function toString(): string
    {
        return (string) $this->value();
    }

    /**
     * 取得值物件的雜湊值
     */
    public function hashCode(): string
    {
        return md5(static::class . $this->toString());
    }

    /**
     * 取得值物件的字串表示
     */
    public function __toString(): string
    {
        return $this->toString();
    }

    /**
     * 複製值物件
     *
     * 值物件是不可變的，所以複製會回傳相同的實例
     */
    public function copy(): static
    {
        return $this;
    }
}
