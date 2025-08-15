<?php

namespace Modules\Shared\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Shared\Domain\Entities\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class SharedDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 創建角色
        $roles = [
            ['name' => 'super_admin', 'display_name' => '超級管理員', 'description' => '系統最高權限擁有者'],
            ['name' => 'admin', 'display_name' => '管理員', 'description' => '校區管理員'],
            ['name' => 'teacher', 'display_name' => '教師', 'description' => '舞蹈教師'],
            ['name' => 'student', 'display_name' => '學生', 'description' => '舞蹈學生'],
            ['name' => 'parent', 'display_name' => '家長', 'description' => '學生家長'],
        ];

        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['name' => $roleData['name']],
                ['guard_name' => 'web']
            );
        }

        // 創建權限
        $permissions = [
            // 用戶管理權限
            ['name' => 'usermanagement.create', 'display_name' => '建立用戶', 'module' => 'UserManagement'],
            ['name' => 'usermanagement.update', 'display_name' => '更新用戶', 'module' => 'UserManagement'],
            ['name' => 'usermanagement.delete', 'display_name' => '刪除用戶', 'module' => 'UserManagement'],
            ['name' => 'usermanagement.view', 'display_name' => '查看用戶', 'module' => 'UserManagement'],
            ['name' => 'usermanagement.list', 'display_name' => '列出用戶', 'module' => 'UserManagement'],
            
            // 課程管理權限
            ['name' => 'coursemanagement.create', 'display_name' => '建立課程', 'module' => 'CourseManagement'],
            ['name' => 'coursemanagement.update', 'display_name' => '更新課程', 'module' => 'CourseManagement'],
            ['name' => 'coursemanagement.delete', 'display_name' => '刪除課程', 'module' => 'CourseManagement'],
            ['name' => 'coursemanagement.view', 'display_name' => '查看課程', 'module' => 'CourseManagement'],
            ['name' => 'coursemanagement.list', 'display_name' => '列出課程', 'module' => 'CourseManagement'],
            
            // 考勤管理權限
            ['name' => 'attendancemanagement.create', 'display_name' => '建立考勤', 'module' => 'AttendanceManagement'],
            ['name' => 'attendancemanagement.update', 'display_name' => '更新考勤', 'module' => 'AttendanceManagement'],
            ['name' => 'attendancemanagement.view', 'display_name' => '查看考勤', 'module' => 'AttendanceManagement'],
            ['name' => 'attendancemanagement.list', 'display_name' => '列出考勤', 'module' => 'AttendanceManagement'],
            
            // 財務管理權限
            ['name' => 'financialmanagement.create', 'display_name' => '建立付款', 'module' => 'FinancialManagement'],
            ['name' => 'financialmanagement.update', 'display_name' => '更新付款', 'module' => 'FinancialManagement'],
            ['name' => 'financialmanagement.view', 'display_name' => '查看付款', 'module' => 'FinancialManagement'],
            ['name' => 'financialmanagement.list', 'display_name' => '列出付款', 'module' => 'FinancialManagement'],
        ];

        foreach ($permissions as $permissionData) {
            Permission::updateOrCreate(
                ['name' => $permissionData['name']],
                ['guard_name' => 'web']
            );
        }

        // 創建超級管理員
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@dancestudio.com'],
            [
                'name' => '超級管理員',
                'password' => Hash::make('password123'),
                'phone' => '0912345678',
                'status' => 'active',
            ]
        );
        $superAdmin->assignRole('super_admin');

        // 創建測試教師
        $teacher = User::updateOrCreate(
            ['email' => 'teacher@dancestudio.com'],
            [
                'name' => '張老師',
                'password' => Hash::make('password123'),
                'phone' => '0923456789',
                'status' => 'active',
            ]
        );
        $teacher->assignRole('teacher');

        // 創建測試學生
        $student = User::updateOrCreate(
            ['email' => 'student@dancestudio.com'],
            [
                'name' => '李同學',
                'password' => Hash::make('password123'),
                'phone' => '0934567890',
                'status' => 'active',
            ]
        );
        $student->assignRole('student');

        echo "✅ 測試資料創建完成！\n";
        echo "超級管理員: admin@dancestudio.com / password123\n";
        echo "教師: teacher@dancestudio.com / password123\n";
        echo "學生: student@dancestudio.com / password123\n";
    }
}
