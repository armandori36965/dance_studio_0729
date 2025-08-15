<?php

namespace Modules\Shared\Domain\Constants;

/**
 * 權限常量定義
 * 統一管理所有權限名稱，避免硬編碼
 */
class PermissionConstants
{
    // 用戶管理權限
    const USER_CREATE = 'usermanagement.create';
    const USER_READ = 'usermanagement.read';
    const USER_UPDATE = 'usermanagement.update';
    const USER_DELETE = 'usermanagement.delete';
    const USER_ASSIGN_ROLE = 'usermanagement.assign_role';

    // 校區管理權限
    const CAMPUS_CREATE = 'campusmanagement.create';
    const CAMPUS_READ = 'campusmanagement.read';
    const CAMPUS_UPDATE = 'campusmanagement.update';
    const CAMPUS_DELETE = 'campusmanagement.delete';

    // 課程管理權限
    const COURSE_CREATE = 'coursemanagement.create';
    const COURSE_READ = 'coursemanagement.read';
    const COURSE_UPDATE = 'coursemanagement.update';
    const COURSE_DELETE = 'coursemanagement.delete';

    // 出勤管理權限
    const ATTENDANCE_CREATE = 'attendancemanagement.create';
    const ATTENDANCE_READ = 'attendancemanagement.read';
    const ATTENDANCE_UPDATE = 'attendancemanagement.update';
    const ATTENDANCE_DELETE = 'attendancemanagement.delete';

    // 財務管理權限
    const FINANCIAL_CREATE = 'financialmanagement.create';
    const FINANCIAL_READ = 'financialmanagement.read';
    const FINANCIAL_UPDATE = 'financialmanagement.update';
    const FINANCIAL_DELETE = 'financialmanagement.delete';

    // 系統管理權限
    const SYSTEM_CREATE = 'systemadministration.create';
    const SYSTEM_READ = 'systemadministration.read';
    const SYSTEM_UPDATE = 'systemadministration.update';
    const SYSTEM_DELETE = 'systemadministration.delete';

    /**
     * 獲取所有權限列表
     */
    public static function getAllPermissions(): array
    {
        return [
            // 用戶管理權限
            self::USER_CREATE,
            self::USER_READ,
            self::USER_UPDATE,
            self::USER_DELETE,
            self::USER_ASSIGN_ROLE,

            // 校區管理權限
            self::CAMPUS_CREATE,
            self::CAMPUS_READ,
            self::CAMPUS_UPDATE,
            self::CAMPUS_DELETE,

            // 課程管理權限
            self::COURSE_CREATE,
            self::COURSE_READ,
            self::COURSE_UPDATE,
            self::COURSE_DELETE,

            // 出勤管理權限
            self::ATTENDANCE_CREATE,
            self::ATTENDANCE_READ,
            self::ATTENDANCE_UPDATE,
            self::ATTENDANCE_DELETE,

            // 財務管理權限
            self::FINANCIAL_CREATE,
            self::FINANCIAL_READ,
            self::FINANCIAL_UPDATE,
            self::FINANCIAL_DELETE,

            // 系統管理權限
            self::SYSTEM_CREATE,
            self::SYSTEM_READ,
            self::SYSTEM_UPDATE,
            self::SYSTEM_DELETE,
        ];
    }

    /**
     * 獲取模組權限列表
     */
    public static function getModulePermissions(string $module): array
    {
        return match ($module) {
            'UserManagement' => [
                self::USER_CREATE,
                self::USER_READ,
                self::USER_UPDATE,
                self::USER_DELETE,
                self::USER_ASSIGN_ROLE,
            ],
            'CampusManagement' => [
                self::CAMPUS_CREATE,
                self::CAMPUS_READ,
                self::CAMPUS_UPDATE,
                self::CAMPUS_DELETE,
            ],
            'CourseManagement' => [
                self::COURSE_CREATE,
                self::COURSE_READ,
                self::COURSE_UPDATE,
                self::COURSE_DELETE,
            ],
            'AttendanceManagement' => [
                self::ATTENDANCE_CREATE,
                self::ATTENDANCE_READ,
                self::ATTENDANCE_UPDATE,
                self::ATTENDANCE_DELETE,
            ],
            'FinancialManagement' => [
                self::FINANCIAL_CREATE,
                self::FINANCIAL_READ,
                self::FINANCIAL_UPDATE,
                self::FINANCIAL_DELETE,
            ],
            'SystemAdministration' => [
                self::SYSTEM_CREATE,
                self::SYSTEM_READ,
                self::SYSTEM_UPDATE,
                self::SYSTEM_DELETE,
            ],
            default => [],
        };
    }
}
