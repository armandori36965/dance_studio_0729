<?php

namespace Modules\Shared\Infrastructure\Cache\Strategies;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;

/**
 * 檔案快取策略
 * 使用檔案系統作為快取後端
 */
class FileCacheStrategy implements CacheStrategy
{
    /**
     * 獲取快取值
     */
    public function get(string $key, $default = null)
    {
        return Cache::store('file')->get($key, $default);
    }

    /**
     * 設置快取值
     */
    public function put(string $key, $value, int $ttl = 3600): bool
    {
        return Cache::store('file')->put($key, $value, $ttl);
    }

    /**
     * 檢查快取是否存在
     */
    public function has(string $key): bool
    {
        return Cache::store('file')->has($key);
    }

    /**
     * 刪除快取值
     */
    public function forget(string $key): bool
    {
        return Cache::store('file')->forget($key);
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
        return Cache::store('file')->remember($key, $ttl, $callback);
    }

    /**
     * 增加計數器
     */
    public function increment(string $key, int $value = 1): int
    {
        $current = (int) $this->get($key, 0);
        $newValue = $current + $value;
        $this->put($key, $newValue);
        return $newValue;
    }

    /**
     * 減少計數器
     */
    public function decrement(string $key, int $value = 1): int
    {
        $current = (int) $this->get($key, 0);
        $newValue = max(0, $current - $value);
        $this->put($key, $newValue);
        return $newValue;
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
}
