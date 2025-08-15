<?php

namespace Modules\Shared\Infrastructure\Cache;

use Illuminate\Support\Facades\Cache;
use Modules\Shared\Infrastructure\Cache\Strategies\CacheStrategy;

/**
 * 快取儲存庫
 * 實現快取服務介面，支援多種快取策略
 */
class CacheRepository implements CacheService
{
    private CacheStrategy $strategy;

    public function __construct(CacheStrategy $strategy)
    {
        $this->strategy = $strategy;
    }

    /**
     * 獲取快取值
     */
    public function get(string $key, $default = null)
    {
        return $this->strategy->get($key, $default);
    }

    /**
     * 設置快取值
     */
    public function put(string $key, $value, int $ttl = 3600): bool
    {
        return $this->strategy->put($key, $value, $ttl);
    }

    /**
     * 檢查快取是否存在
     */
    public function has(string $key): bool
    {
        return $this->strategy->has($key);
    }

    /**
     * 刪除快取值
     */
    public function forget(string $key): bool
    {
        return $this->strategy->forget($key);
    }

    /**
     * 清除所有快取
     */
    public function flush(): bool
    {
        return $this->strategy->flush();
    }

    /**
     * 獲取或設置快取值（如果不存在）
     */
    public function remember(string $key, int $ttl, callable $callback)
    {
        return $this->strategy->remember($key, $ttl, $callback);
    }

    /**
     * 增加計數器
     */
    public function increment(string $key, int $value = 1): int
    {
        return $this->strategy->increment($key, $value);
    }

    /**
     * 減少計數器
     */
    public function decrement(string $key, int $value = 1): int
    {
        return $this->strategy->decrement($key, $value);
    }

    /**
     * 設置多個快取值
     */
    public function putMany(array $values, int $ttl = 3600): bool
    {
        return $this->strategy->putMany($values, $ttl);
    }

    /**
     * 獲取多個快取值
     */
    public function getMany(array $keys): array
    {
        return $this->strategy->getMany($keys);
    }

    /**
     * 設置快取策略
     */
    public function setStrategy(CacheStrategy $strategy): void
    {
        $this->strategy = $strategy;
    }

    /**
     * 獲取當前快取策略
     */
    public function getStrategy(): CacheStrategy
    {
        return $this->strategy;
    }
}
