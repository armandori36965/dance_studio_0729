<?php

namespace Modules\UserManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Shared\Domain\Entities\User;
use Illuminate\Support\Facades\Hash;

/**
 * 用戶管理資料庫填充器
 */
class UserManagementDatabaseSeeder extends Seeder
{
    /**
     * 運行資料庫填充
     */
    public function run(): void
    {
        // 先運行 RBAC 權限系統
        $this->call(RbacSeeder::class);

        // 創建超級管理員
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@dancestudio.com'],
            [
                'name' => '超級管理員',
                'password' => Hash::make('password'),
                'phone' => '0912345678',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        
        // 分配超級管理員角色
        $superAdmin->assignRole('super_admin');

        // 創建一般管理員
        $admin = User::firstOrCreate(
            ['email' => 'manager@dancestudio.com'],
            [
                'name' => '管理員',
                'password' => Hash::make('password'),
                'phone' => '0923456789',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        
        // 分配管理員角色
        $admin->assignRole('admin');

        // 創建教師
        $teacher1 = User::firstOrCreate(
            ['email' => 'teacher1@dancestudio.com'],
            [
                'name' => '張老師',
                'password' => Hash::make('password'),
                'phone' => '0934567890',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $teacher1->assignRole('teacher');

        $teacher2 = User::firstOrCreate(
            ['email' => 'teacher2@dancestudio.com'],
            [
                'name' => '李老師',
                'password' => Hash::make('password'),
                'phone' => '0945678901',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $teacher2->assignRole('teacher');

        // 創建學生
        $student1 = User::firstOrCreate(
            ['email' => 'student1@dancestudio.com'],
            [
                'name' => '王小明',
                'password' => Hash::make('password'),
                'phone' => '0956789012',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $student1->assignRole('student');

        $student2 = User::firstOrCreate(
            ['email' => 'student2@dancestudio.com'],
            [
                'name' => '李小華',
                'password' => Hash::make('password'),
                'phone' => '0967890123',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $student2->assignRole('student');

        // 創建測試用戶（使用工廠）
        // User::factory(10)->create();
        // User::factory(5)->inactive()->create();
        // User::factory(3)->unverified()->create();
    }
}
