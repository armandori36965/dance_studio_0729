<?php

namespace Modules\Shared\Infrastructure\Cache\Strategies;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Artisan;

/**
 * Redis 快取策略
 * 使用 Redis 作為快取後端
 */
class RedisCacheStrategy implements CacheStrategy
{
    private string $connection;

    public function __construct(string $connection = 'default')
    {
        $this->connection = $connection;
    }

    /**
     * 獲取快取值
     */
    public function get(string $key, $default = null)
    {
        return Cache::store('redis')->get($key, $default);
    }

    /**
     * 設置快取值
     */
    public function put(string $key, $value, int $ttl = 3600): bool
    {
        return Cache::store('redis')->put($key, $value, $ttl);
    }

    /**
     * 檢查快取是否存在
     */
    public function has(string $key): bool
    {
        return Cache::store('redis')->has($key);
    }

    /**
     * 刪除快取值
     */
    public function forget(string $key): bool
    {
        return Cache::store('redis')->forget($key);
    }

    /**
     * 清除所有快取
     */
    public function flush(): bool
    {
        // 使用 Artisan 命令清除快取
        Artisan::call('cache:clear');
        return true;
    }

    /**
     * 獲取或設置快取值（如果不存在）
     */
    public function remember(string $key, int $ttl, callable $callback)
    {
        return Cache::store('redis')->remember($key, $ttl, $callback);
    }

    /**
     * 增加計數器
     */
    public function increment(string $key, int $value = 1): int
    {
        return Redis::connection($this->connection)->incrby($key, $value);
    }

    /**
     * 減少計數器
     */
    public function decrement(string $key, int $value = 1): int
    {
        return Redis::connection($this->connection)->decrby($key, $value);
    }

    /**
     * 設置多個快取值
     */
    public function putMany(array $values, int $ttl = 3600): bool
    {
        foreach ($values as $key => $value) {
            if (!$this->put($key, $value, $ttl)) {
                return false;
            }
        }
        return true;
    }

    /**
     * 獲取多個快取值
     */
    public function getMany(array $keys): array
    {
        $result = [];
        foreach ($keys as $key) {
            $result[$key] = $this->get($key);
        }
        return $result;
    }

    /**
     * 設置快取標籤
     */
    public function tags(array $names)
    {
        // 暫時返回 null，需要實作標籤功能
        return null;
    }

    /**
     * 獲取 Redis 連接
     */
    public function getRedisConnection()
    {
        return Redis::connection($this->connection);
    }
}
