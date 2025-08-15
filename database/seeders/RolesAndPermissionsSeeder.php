<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

/**
 * 角色和權限 Seeder
 * 建立舞蹈工作室管理系統的核心角色和權限
 */
class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * 執行 Seeder
     */
    public function run(): void
    {
        $this->createPermissions();
        $this->createRoles();
        $this->assignPermissionsToRoles();
    }

    /**
     * 創建權限
     */
    private function createPermissions(): void
    {
        $permissions = [
            // 用戶管理權限
            ['name' => 'usermanagement.create', 'display_name' => '創建用戶', 'module' => 'UserManagement'],
            ['name' => 'usermanagement.update', 'display_name' => '更新用戶', 'module' => 'UserManagement'],
            ['name' => 'usermanagement.delete', 'display_name' => '刪除用戶', 'module' => 'UserManagement'],
            ['name' => 'usermanagement.view', 'display_name' => '查看用戶', 'module' => 'UserManagement'],
            ['name' => 'usermanagement.activate', 'display_name' => '啟用用戶', 'module' => 'UserManagement'],
            ['name' => 'usermanagement.deactivate', 'display_name' => '停用用戶', 'module' => 'UserManagement'],

            // 校區管理權限
            ['name' => 'campusmanagement.create', 'display_name' => '創建校區', 'module' => 'CampusManagement'],
            ['name' => 'campusmanagement.update', 'display_name' => '更新校區', 'module' => 'CampusManagement'],
            ['name' => 'campusmanagement.delete', 'display_name' => '刪除校區', 'module' => 'CampusManagement'],
            ['name' => 'campusmanagement.view', 'display_name' => '查看校區', 'module' => 'CampusManagement'],

            // 課程管理權限
            ['name' => 'coursemanagement.create', 'display_name' => '創建課程', 'module' => 'CourseManagement'],
            ['name' => 'coursemanagement.update', 'display_name' => '更新課程', 'module' => 'CourseManagement'],
            ['name' => 'coursemanagement.delete', 'display_name' => '刪除課程', 'module' => 'CourseManagement'],
            ['name' => 'coursemanagement.view', 'display_name' => '查看課程', 'module' => 'CourseManagement'],
            ['name' => 'coursemanagement.schedule', 'display_name' => '排課', 'module' => 'CourseManagement'],
            ['name' => 'coursemanagement.enroll', 'display_name' => '報名課程', 'module' => 'CourseManagement'],

            // 考勤管理權限
            ['name' => 'attendancemanagement.mark', 'display_name' => '標記出勤', 'module' => 'AttendanceManagement'],
            ['name' => 'attendancemanagement.update', 'display_name' => '更新出勤', 'module' => 'AttendanceManagement'],
            ['name' => 'attendancemanagement.view', 'display_name' => '查看出勤', 'module' => 'AttendanceManagement'],
            ['name' => 'attendancemanagement.report', 'display_name' => '出勤報表', 'module' => 'AttendanceManagement'],

            // 財務管理權限
            ['name' => 'financialmanagement.create', 'display_name' => '創建付款', 'module' => 'FinancialManagement'],
            ['name' => 'financialmanagement.update', 'display_name' => '更新付款', 'module' => 'FinancialManagement'],
            ['name' => 'financialmanagement.delete', 'display_name' => '刪除付款', 'module' => 'FinancialManagement'],
            ['name' => 'financialmanagement.view', 'display_name' => '查看付款', 'module' => 'FinancialManagement'],
            ['name' => 'financialmanagement.refund', 'display_name' => '退款', 'module' => 'FinancialManagement'],
            ['name' => 'financialmanagement.invoice', 'display_name' => '生成發票', 'module' => 'FinancialManagement'],

            // 報表權限
            ['name' => 'reporting.generate', 'display_name' => '生成報表', 'module' => 'Reporting'],
            ['name' => 'reporting.view', 'display_name' => '查看報表', 'module' => 'Reporting'],
            ['name' => 'reporting.export', 'display_name' => '匯出報表', 'module' => 'Reporting'],

            // 系統管理權限
            ['name' => 'systemadministration.config', 'display_name' => '系統配置', 'module' => 'SystemAdministration'],
            ['name' => 'systemadministration.backup', 'display_name' => '系統備份', 'module' => 'SystemAdministration'],
            ['name' => 'systemadministration.logs', 'display_name' => '查看日誌', 'module' => 'SystemAdministration'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission['name']],
                [
                    'guard_name' => 'web',
                ]
            );
        }
    }

    /**
     * 創建角色
     */
    private function createRoles(): void
    {
        $roles = [
            [
                'name' => 'super_admin',
                'display_name' => '超級管理員',
                'description' => '擁有系統所有權限的超級管理員'
            ],
            [
                'name' => 'admin',
                'display_name' => '管理員',
                'description' => '擁有大部分管理權限的管理員'
            ],
            [
                'name' => 'teacher',
                'display_name' => '教師',
                'description' => '負責課程教學的教師'
            ],
            [
                'name' => 'senior_teacher',
                'display_name' => '資深教師',
                'description' => '擁有更多權限的資深教師'
            ],
            [
                'name' => 'student',
                'display_name' => '學生',
                'description' => '學習舞蹈的學生'
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['name' => $role['name']],
                [
                    'guard_name' => 'web',
                ]
            );
        }
    }

    /**
     * 分配權限給角色
     */
    private function assignPermissionsToRoles(): void
    {
        // 超級管理員擁有所有權限
        $superAdmin = Role::where('name', 'super_admin')->first();
        $allPermissions = Permission::all();
        $superAdmin->syncPermissions($allPermissions);

        // 管理員權限
        $admin = Role::where('name', 'admin')->first();
        $adminPermissions = Permission::whereNotIn('name', [
            'systemadministration.config',
            'systemadministration.backup',
            'systemadministration.logs'
        ])->get();
        $admin->syncPermissions($adminPermissions);

        // 資深教師權限
        $seniorTeacher = Role::where('name', 'senior_teacher')->first();
        $seniorTeacherPermissions = Permission::whereIn('name', [
            'coursemanagement.create',
            'coursemanagement.update',
            'coursemanagement.view',
            'coursemanagement.schedule',
            'attendancemanagement.mark',
            'attendancemanagement.update',
            'attendancemanagement.view',
            'attendancemanagement.report',
            'financialmanagement.view',
            'reporting.view',
        ])->get();
        $seniorTeacher->syncPermissions($seniorTeacherPermissions);

        // 教師權限
        $teacher = Role::where('name', 'teacher')->first();
        $teacherPermissions = Permission::whereIn('name', [
            'coursemanagement.view',
            'coursemanagement.schedule',
            'attendancemanagement.mark',
            'attendancemanagement.view',
            'financialmanagement.view',
        ])->get();
        $teacher->syncPermissions($teacherPermissions);

        // 學生權限
        $student = Role::where('name', 'student')->first();
        $studentPermissions = Permission::whereIn('name', [
            'coursemanagement.view',
            'coursemanagement.enroll',
            'attendancemanagement.view',
            'financialmanagement.view',
        ])->get();
        $student->syncPermissions($studentPermissions);
    }
}
