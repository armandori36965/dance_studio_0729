<?php

namespace Modules\UserManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

/**
 * RBAC 權限系統資料填充器
 */
class RbacSeeder extends Seeder
{
    /**
     * 運行資料庫填充
     */
    public function run(): void
    {
        // 創建權限
        $this->createPermissions();
        
        // 創建角色
        $this->createRoles();
        
        // 分配權限給角色
        $this->assignPermissionsToRoles();
    }

    /**
     * 創建權限
     */
    private function createPermissions(): void
    {
        // 用戶管理權限
        Permission::firstOrCreate(['name' => 'usermanagement.create'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'usermanagement.read'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'usermanagement.update'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'usermanagement.delete'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'usermanagement.assign_role'], ['guard_name' => 'web']);

        // 校區管理權限
        Permission::firstOrCreate(['name' => 'campusmanagement.create'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'campusmanagement.read'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'campusmanagement.update'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'campusmanagement.delete'], ['guard_name' => 'web']);

        // 課程管理權限
        Permission::firstOrCreate(['name' => 'coursemanagement.create'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'coursemanagement.read'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'coursemanagement.update'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'coursemanagement.delete'], ['guard_name' => 'web']);

        // 出勤管理權限
        Permission::firstOrCreate(['name' => 'attendancemanagement.create'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'attendancemanagement.read'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'usermanagement.update'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'attendancemanagement.delete'], ['guard_name' => 'web']);

        // 財務管理權限
        Permission::firstOrCreate(['name' => 'financialmanagement.create'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'financialmanagement.read'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'financialmanagement.update'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'financialmanagement.delete'], ['guard_name' => 'web']);

        // 系統管理權限
        Permission::firstOrCreate(['name' => 'systemadministration.create'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'systemadministration.read'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'systemadministration.update'], ['guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'systemadministration.delete'], ['guard_name' => 'web']);
    }

    /**
     * 創建角色
     */
    private function createRoles(): void
    {
        // 超級管理員
        Role::firstOrCreate(['name' => 'super_admin'], ['guard_name' => 'web']);

        // 管理員
        Role::firstOrCreate(['name' => 'admin'], ['guard_name' => 'web']);

        // 教師
        Role::firstOrCreate(['name' => 'teacher'], ['guard_name' => 'web']);

        // 學生
        Role::firstOrCreate(['name' => 'student'], ['guard_name' => 'web']);
    }

    /**
     * 分配權限給角色
     */
    private function assignPermissionsToRoles(): void
    {
        // 超級管理員 - 所有權限
        $superAdmin = Role::findByName('super_admin');
        $superAdmin->givePermissionTo(Permission::all());

        // 管理員 - 大部分權限
        $admin = Role::findByName('admin');
        $admin->givePermissionTo([
            'usermanagement.create', 'usermanagement.read', 'usermanagement.update', 'usermanagement.assign_role',
            'campusmanagement.create', 'campusmanagement.read', 'campusmanagement.update',
            'coursemanagement.create', 'coursemanagement.read', 'coursemanagement.update',
            'attendancemanagement.create', 'attendancemanagement.read', 'attendancemanagement.update',
            'financialmanagement.create', 'financialmanagement.read', 'financialmanagement.update',
            'systemadministration.read'
        ]);

        // 教師 - 教學相關權限
        $teacher = Role::findByName('teacher');
        $teacher->givePermissionTo([
            'usermanagement.read',
            'campusmanagement.read',
            'coursemanagement.read', 'coursemanagement.update',
            'attendancemanagement.create', 'attendancemanagement.read', 'attendancemanagement.update',
            'financialmanagement.read'
        ]);

        // 學生 - 基本查看權限
        $student = Role::findByName('student');
        $student->givePermissionTo([
            'campusmanagement.read',
            'coursemanagement.read',
            'attendancemanagement.read',
            'financialmanagement.read'
        ]);
    }
}
