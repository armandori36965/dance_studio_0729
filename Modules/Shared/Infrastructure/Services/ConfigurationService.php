<?php

namespace Modules\Shared\Infrastructure\Services;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Cache;

/**
 * 配置服務
 * 提供模組配置管理功能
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
     * 設定模組配置
     */
    public function setModuleConfig(string $module, string $key, $value): void
    {
        $configKey = "modules.{$module}.{$key}";
        Config::set($configKey, $value);
    }

    /**
     * 檢查模組是否啟用
     */
    public function isModuleEnabled(string $module): bool
    {
        return $this->getModuleConfig($module, 'enabled', false);
    }

    /**
     * 獲取模組版本
     */
    public function getModuleVersion(string $module): string
    {
        return $this->getModuleConfig($module, 'version', '1.0.0');
    }

    /**
     * 獲取模組名稱
     */
    public function getModuleName(string $module): string
    {
        return $this->getModuleConfig($module, 'name', ucfirst($module));
    }

    /**
     * 獲取所有啟用的模組
     */
    public function getEnabledModules(): array
    {
        $modules = Config::get('modules', []);
        $enabledModules = [];

        foreach ($modules as $module => $config) {
            if ($this->isModuleEnabled($module)) {
                $enabledModules[$module] = $config;
            }
        }

        return $enabledModules;
    }

    /**
     * 清除模組配置快取
     */
    public function clearModuleCache(string $module): void
    {
        Cache::forget("module_config_{$module}");
    }
}
