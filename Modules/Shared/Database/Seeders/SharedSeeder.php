<?php

namespace Modules\Shared\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SharedSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedSystemSettings();
        $this->seedAuditLogs();
    }

    /**
     * 填充系統設定
     */
    private function seedSystemSettings(): void
    {
        $settings = [
            [
                'key' => 'app.name',
                'value' => '舞蹈工作室管理系統',
                'type' => 'string',
                'group' => 'general',
                'description' => '應用程式名稱',
                'is_public' => true,
                'is_encrypted' => false,
                'module' => 'Shared',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'app.timezone',
                'value' => 'Asia/Taipei',
                'type' => 'string',
                'group' => 'general',
                'description' => '系統時區',
                'is_public' => false,
                'is_encrypted' => false,
                'module' => 'Shared',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'notification.email.enabled',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'notification',
                'description' => '啟用 Email 通知',
                'is_public' => false,
                'is_encrypted' => false,
                'module' => 'Shared',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'security.jwt.ttl',
                'value' => '60',
                'type' => 'integer',
                'group' => 'security',
                'description' => 'JWT Token 有效期限（分鐘）',
                'is_public' => false,
                'is_encrypted' => false,
                'module' => 'Shared',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'cache.default_ttl',
                'value' => '3600',
                'type' => 'integer',
                'group' => 'performance',
                'description' => '預設快取時間（秒）',
                'is_public' => false,
                'is_encrypted' => false,
                'module' => 'Shared',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($settings as $setting) {
            DB::table('system_settings')->insertOrIgnore($setting);
        }
    }

    /**
     * 填充審計日誌範例
     */
    private function seedAuditLogs(): void
    {
        $logs = [
            [
                'user_id' => 'system',
                'action' => 'system.initialized',
                'resource_type' => 'System',
                'resource_id' => 'shared',
                'old_values' => null,
                'new_values' => json_encode(['version' => '1.0.0']),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Seeder',
                'module' => 'Shared',
                'description' => '系統初始化完成',
                'metadata' => json_encode(['seeder' => true]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($logs as $log) {
            DB::table('audit_logs')->insertOrIgnore($log);
        }
    }
}
