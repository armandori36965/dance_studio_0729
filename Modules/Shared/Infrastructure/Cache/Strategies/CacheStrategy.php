<?php

namespace Modules\Shared\Infrastructure\Cache\Strategies;

/**
 * 快取策略介面
 * 定義快取策略的基本方法
 */
interface CacheStrategy
{
    /**
     * 獲取快取值
     */
    public function get(string $key, $default = null);

    /**
     * 設置快取值
     */
    public function put(string $key, $value, int $ttl = 3600): bool;

    /**
     * 檢查快取是否存在
     */
    public function has(string $key): bool;

    /**
     * 刪除快取值
     */
    public function forget(string $key): bool;

    /**
     * 清除所有快取
     */
    public function flush(): bool;

    /**
     * 獲取或設置快取值（如果不存在）
     */
    public function remember(string $key, int $ttl, callable $callback);

    /**
     * 增加計數器
     */
    public function increment(string $key, int $value = 1): int;

    /**
     * 減少計數器
     */
    public function decrement(string $key, int $value = 1): int;

    /**
     * 設置多個快取值
     */
    public function putMany(array $values, int $ttl = 3600): bool;

    /**
     * 獲取多個快取值
     */
    public function getMany(array $keys): array;
}
