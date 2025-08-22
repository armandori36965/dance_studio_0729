<?php

namespace Modules\Shared\Domain\Entities;

/**
 * 實體基類
 *
 * 領域驅動設計 (DDD) 中的實體概念
 * 具有唯一識別符的領域物件
 */
abstract class Entity
{
    /**
     * 實體的唯一識別符
     */
    protected $id;

    /**
     * 建立時間
     */
    protected \DateTimeImmutable $createdAt;

    /**
     * 更新時間
     */
    protected \DateTimeImmutable $updatedAt;

    /**
     * 取得實體的唯一識別符
     */
    public function id()
    {
        return $this->id;
    }

    /**
     * 取得建立時間
     */
    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    /**
     * 取得更新時間
     */
    public function updatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    /**
     * 更新實體的最後修改時間
     */
    protected function touch(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    /**
     * 檢查兩個實體是否相等
     *
     * 實體的相等性由 ID 決定
     */
    public function equals(?Entity $other): bool
    {
        if ($other === null) {
            return false;
        }

        if (get_class($this) !== get_class($other)) {
            return false;
        }

        return $this->id()->equals($other->id());
    }

    /**
     * 取得實體的雜湊值
     *
     * 基於 ID 的雜湊值
     */
    public function hashCode(): string
    {
        return md5(static::class . $this->id()->value());
    }

    /**
     * 取得實體的字串表示
     */
    public function __toString(): string
    {
        return static::class . '[' . $this->id() . ']';
    }
}
