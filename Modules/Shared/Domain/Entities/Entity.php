<?php

namespace Modules\Shared\Domain\Entities;

/**
 * 實體基類
 * 所有實體都應該繼承此類
 */
abstract class Entity
{
    /**
     * 實體 ID
     */
    protected $id;

    /**
     * 獲取實體 ID
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * 設置實體 ID
     */
    public function setId($id): void
    {
        $this->id = $id;
    }

    /**
     * 比較兩個實體是否相等
     */
    public function equals(Entity $other): bool
    {
        if ($this === $other) {
            return true;
        }

        return $this->getId() === $other->getId();
    }
}
