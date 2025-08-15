<?php

namespace Modules\UserManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Modules\UserManagement\Infrastructure\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

/**
 * UserManagement 模組 Seeder
 * 建立用戶管理相關的初始資料
 */
class UserManagementSeeder extends Seeder
{
    /**
     * 執行 Seeder
     */
    public function run(): void
    {
        $this->createDefaultUsers();
        $this->createUserProfiles();
        $this->createNotificationSettings();
        $this->createUserPreferences();
    }

    /**
     * 創建預設用戶
     */
    private function createDefaultUsers(): void
    {
        // 創建超級管理員
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@dance.com'],
            [
                'name' => '超級管理員',
                'password' => Hash::make('superadmin123'),
                'phone' => '0912345678',
                'role' => 'super_admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // 創建系統管理員
        $admin = User::firstOrCreate(
            ['email' => 'admin@dance.com'],
            [
                'name' => '系統管理員',
                'password' => Hash::make('admin123'),
                'phone' => '0923456789',
                'role' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // 創建教師
        $teacher = User::firstOrCreate(
            ['email' => 'teacher@dance.com'],
            [
                'name' => '舞蹈教師',
                'password' => Hash::make('teacher123'),
                'phone' => '0934567890',
                'role' => 'teacher',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // 創建學生
        $student = User::firstOrCreate(
            ['email' => 'student@dance.com'],
            [
                'name' => '舞蹈學員',
                'password' => Hash::make('student123'),
                'phone' => '0945678901',
                'role' => 'student',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // 分配角色
        $superAdminRole = Role::where('name', 'super_admin')->first();
        $adminRole = Role::where('name', 'admin')->first();
        $teacherRole = Role::where('name', 'teacher')->first();
        $studentRole = Role::where('name', 'student')->first();

        if ($superAdminRole) {
            $superAdmin->assignRole($superAdminRole);
        }
        if ($adminRole) {
            $admin->assignRole($adminRole);
        }
        if ($teacherRole) {
            $teacher->assignRole($teacherRole);
        }
        if ($studentRole) {
            $student->assignRole($studentRole);
        }

        $this->command->info('預設用戶創建完成');
    }

    /**
     * 創建用戶資料
     */
    private function createUserProfiles(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            DB::table('user_profiles')->updateOrInsert(
                ['user_id' => $user->id],
                [
                    'student_id' => $user->role === 'student' ? 'S' . str_pad($user->id, 6, '0', STR_PAD_LEFT) : null,
                    'teacher_id' => $user->role === 'teacher' ? 'T' . str_pad($user->id, 6, '0', STR_PAD_LEFT) : null,
                    'birth_date' => now()->subYears(rand(18, 50))->format('Y-m-d'),
                    'gender' => ['male', 'female'][rand(0, 1)],
                    'address' => '台北市信義區信義路五段7號',
                    'emergency_contact' => '緊急聯絡人',
                    'emergency_phone' => '0987654321',
                    'medical_notes' => null,
                    'dance_experience' => $user->role === 'teacher' ? '專業舞蹈教師，擁有10年教學經驗' : '初學者',
                    'preferences' => json_encode([
                        'language' => 'zh_TW',
                        'timezone' => 'Asia/Taipei',
                        'theme' => 'light'
                    ]),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $this->command->info('用戶資料創建完成');
    }

    /**
     * 創建通知設定
     */
    private function createNotificationSettings(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            DB::table('user_notification_settings')->updateOrInsert(
                ['user_id' => $user->id],
                [
                    'email_notifications' => true,
                    'sms_notifications' => false,
                    'push_notifications' => true,
                    'notification_types' => json_encode([
                        'course_reminder' => true,
                        'payment_due' => true,
                        'system_maintenance' => true,
                        'promotional' => false
                    ]),
                    'quiet_hours_start' => '22:00:00',
                    'quiet_hours_end' => '08:00:00',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $this->command->info('通知設定創建完成');
    }

    /**
     * 創建用戶偏好設定
     */
    private function createUserPreferences(): void
    {
        $users = User::all();

        $preferences = [
            'dashboard_layout' => 'default',
            'table_rows_per_page' => '25',
            'show_advanced_options' => 'false',
            'auto_save_forms' => 'true',
            'enable_sound_notifications' => 'true',
            'default_calendar_view' => 'month',
            'show_tutorial_tips' => 'true',
        ];

        foreach ($users as $user) {
            foreach ($preferences as $key => $value) {
                DB::table('user_preferences')->updateOrInsert(
                    ['user_id' => $user->id, 'preference_key' => $key],
                    [
                        'preference_value' => $value,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }

        $this->command->info('用戶偏好設定創建完成');
    }
}
