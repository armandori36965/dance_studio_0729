<?php

namespace Modules\Shared\Application\DTOs;

/**
 * 基礎 DTO 類
 * 所有 DTO 都應該繼承此類
 */
abstract class BaseDTO
{
    /**
     * 轉換為陣列
     */
    abstract public function toArray(): array;
    
    /**
     * 從陣列創建 DTO
     */
    abstract public static function fromArray(array $data): static;
    
    /**
     * 轉換為 JSON
     */
    public function toJson(): string
    {
        return json_encode($this->toArray(), JSON_UNESCAPED_UNICODE);
    }
    
    /**
     * 從 JSON 創建 DTO
     */
    public static function fromJson(string $json): static
    {
        $data = json_decode($json, true);
        return static::fromArray($data);
    }
}
