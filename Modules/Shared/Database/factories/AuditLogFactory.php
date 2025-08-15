<?php

namespace Modules\Shared\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Shared\Infrastructure\Models\AuditLog;

/**
 * 審計日誌工廠
 */
class AuditLogFactory extends Factory
{
    protected $model = AuditLog::class;

    /**
     * 定義模型的預設狀態
     */
    public function definition(): array
    {
        return [
            'user_id' => $this->faker->uuid(),
            'action' => $this->faker->randomElement([
                'user.login',
                'user.logout',
                'user.create',
                'user.update',
                'user.delete',
                'course.create',
                'course.update',
                'course.delete',
                'payment.process',
                'payment.refund',
                'system.backup',
                'system.maintenance',
            ]),
            'resource_type' => $this->faker->randomElement([
                'User',
                'Course',
                'Payment',
                'System',
                'Campus',
                'Attendance',
            ]),
            'resource_id' => $this->faker->uuid(),
            'old_values' => $this->faker->optional() ? json_encode([]) : null,
            'new_values' => $this->faker->optional() ? json_encode([]) : null,
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
            'module' => $this->faker->randomElement([
                'Shared',
                'UserManagement',
                'CourseManagement',
                'FinancialManagement',
                'CampusManagement',
                'AttendanceManagement',
            ]),
            'description' => $this->generateChineseDescription(), // 生成中文描述
            'metadata' => $this->faker->optional() ? json_encode([]) : null,
            'created_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }

    /**
     * 用戶登入狀態
     */
    public function userLogin(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'action' => 'user.login',
                'resource_type' => 'User',
                'description' => '用戶登入系統',
                'new_values' => json_encode([
                    'login_at' => now()->toISOString(),
                    'ip_address' => $this->faker->ipv4(),
                    'user_agent' => $this->faker->userAgent(),
                ]),
            ];
        });
    }

    /**
     * 用戶登出狀態
     */
    public function userLogout(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'action' => 'user.logout',
                'resource_type' => 'User',
                'description' => '用戶登出系統',
                'new_values' => json_encode([
                    'logout_at' => now()->toISOString(),
                    'session_duration' => $this->faker->numberBetween(300, 3600),
                ]),
            ];
        });
    }

    /**
     * 創建資源狀態
     */
    public function createResource(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'action' => $this->faker->randomElement(['user.create', 'course.create', 'payment.create']),
                'description' => '創建新資源',
                'new_values' => json_encode([
                    'created_at' => now()->toISOString(),
                    'created_by' => $this->faker->uuid(),
                ]),
            ];
        });
    }

    /**
     * 更新資源狀態
     */
    public function updateResource(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'action' => $this->faker->randomElement(['user.update', 'course.update', 'payment.update']),
                'description' => '更新資源',
                'old_values' => json_encode([
                    'name' => $this->faker->word(),
                    'status' => 'active',
                ]),
                'new_values' => json_encode([
                    'name' => $this->faker->word(),
                    'status' => 'inactive',
                    'updated_at' => now()->toISOString(),
                ]),
            ];
        });
    }

    /**
     * 刪除資源狀態
     */
    public function deleteResource(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'action' => $this->faker->randomElement(['user.delete', 'course.delete', 'payment.delete']),
                'description' => '刪除資源',
                'old_values' => json_encode([
                    'id' => $this->faker->uuid(),
                    'name' => $this->faker->word(),
                    'deleted_at' => now()->toISOString(),
                ]),
            ];
        });
    }

    /**
     * 系統事件狀態
     */
    public function systemEvent(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'action' => $this->faker->randomElement(['system.backup', 'system.maintenance', 'system.update']),
                'resource_type' => 'System',
                'module' => 'Shared',
                'description' => '系統維護事件',
                'new_values' => json_encode([
                    'event_type' => 'maintenance',
                    'duration' => $this->faker->numberBetween(60, 3600),
                    'status' => 'completed',
                ]),
            ];
        });
    }

    /**
     * 權限相關狀態
     */
    public function permissionEvent(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'action' => $this->faker->randomElement(['permission.grant', 'permission.revoke', 'role.assign']),
                'resource_type' => 'Permission',
                'description' => '權限變更事件',
                'old_values' => json_encode([
                    'permissions' => ['read'],
                ]),
                'new_values' => json_encode([
                    'permissions' => ['read', 'write', 'delete'],
                ]),
            ];
        });
    }

    /**
     * 生成中文描述
     */
    private function generateChineseDescription(): string
    {
        $descriptions = [
            '用戶進行了系統操作',
            '資料庫記錄已更新',
            '系統配置發生變更',
            '用戶權限進行調整',
            '課程資訊已修改',
            '付款記錄已建立',
            '學生資料已更新',
            '教師資訊已變更',
            '課程安排已調整',
            '系統維護已完成',
            '備份作業已執行',
            '登入記錄已建立',
            '登出記錄已記錄',
            '資料匯出已完成',
            '報表已生成完成'
        ];
        
        return $this->faker->randomElement($descriptions);
    }
}
