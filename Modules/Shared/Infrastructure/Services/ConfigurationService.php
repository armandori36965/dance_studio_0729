<?php

namespace Modules\Shared\Infrastructure\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Modules\Shared\Domain\Exceptions\DomainException;

/**
 * 配置服務
 * 用於管理模組配置和系統設定
 */
class ConfigurationService
{
    /**
     * 獲取模組配置
     */
    public function getModuleConfig(string $module, string $key = null, $default = null)
    {
        $configKey = "modules.{$module}";
        
        if ($key) {
            $configKey .= ".{$key}";
        }
        
        return Config::get($configKey, $default);
    }

    /**
     * 設置模組配置
     */
    public function setModuleConfig(string $module, string $key, $value): void
    {
        $configKey = "modules.{$module}.{$key}";
        Config::set($configKey, $value);
        
        // 清除快取
        Cache::forget("module_config_{$module}_{$key}");
    }

    /**
     * 獲取系統配置
     */
    public function getSystemConfig(string $key, $default = null)
    {
        return Config::get("system.{$key}", $default);
    }

    /**
     * 設置系統配置
     */
    public function setSystemConfig(string $key, $value): void
    {
        Config::set("system.{$key}", $value);
        
        // 清除快取
        Cache::forget("system_config_{$key}");
    }

    /**
     * 獲取快取的配置
     */
    public function getCachedConfig(string $key, $default = null)
    {
        return Cache::remember("config_{$key}", 3600, function () use ($key, $default) {
            return Config::get($key, $default);
        });
    }

    /**
     * 清除配置快取
     */
    public function clearConfigCache(string $pattern = null): void
    {
        if ($pattern) {
            Cache::flush();
        } else {
            Cache::flush();
        }
    }

    /**
     * 獲取所有模組配置
     */
    public function getAllModuleConfigs(): array
    {
        $modules = ['UserManagement', 'CourseManagement', 'AttendanceManagement', 
                   'FinancialManagement', 'CampusManagement', 'SystemAdministration'];
        
        $configs = [];
        foreach ($modules as $module) {
            $configs[$module] = $this->getModuleConfig($module);
        }
        
        return $configs;
    }

    /**
     * 驗證配置
     */
    public function validateConfig(array $config, array $rules): bool
    {
        foreach ($rules as $key => $rule) {
            if (!isset($config[$key])) {
                throw new DomainException(
                    "缺少必要配置: {$key}",
                    'MISSING_CONFIG',
                    ['key' => $key],
                    400
                );
            }
            
            if (!$this->validateConfigValue($config[$key], $rule)) {
                throw new DomainException(
                    "配置值無效: {$key}",
                    'INVALID_CONFIG',
                    ['key' => $key, 'value' => $config[$key]],
                    400
                );
            }
        }
        
        return true;
    }

    /**
     * 驗證配置值
     */
    private function validateConfigValue($value, $rule): bool
    {
        switch ($rule) {
            case 'required':
                return !empty($value);
            case 'string':
                return is_string($value);
            case 'integer':
                return is_integer($value);
            case 'boolean':
                return is_bool($value);
            case 'array':
                return is_array($value);
            default:
                return true;
        }
    }

    /**
     * 獲取環境配置
     */
    public function getEnvironmentConfig(): array
    {
        return [
            'app_name' => config('app.name'),
            'app_env' => config('app.env'),
            'app_debug' => config('app.debug'),
            'database_connection' => config('database.default'),
            'cache_driver' => config('cache.default'),
            'queue_connection' => config('queue.default'),
        ];
    }

    /**
     * 檢查系統健康狀態
     */
    public function checkSystemHealth(): array
    {
        $health = [
            'database' => $this->checkDatabaseConnection(),
            'cache' => $this->checkCacheConnection(),
            'queue' => $this->checkQueueConnection(),
            'storage' => $this->checkStorageConnection(),
        ];
        
        return $health;
    }

    /**
     * 檢查資料庫連接
     */
    private function checkDatabaseConnection(): bool
    {
        try {
            DB::connection()->getPdo();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 檢查快取連接
     */
    private function checkCacheConnection(): bool
    {
        try {
            Cache::store()->get('health_check');
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 檢查佇列連接
     */
    private function checkQueueConnection(): bool
    {
        try {
            Queue::connection()->size('default');
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 檢查儲存連接
     */
    private function checkStorageConnection(): bool
    {
        try {
            Storage::disk()->exists('health_check');
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
