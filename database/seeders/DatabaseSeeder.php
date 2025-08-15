<?php

namespace Database\Seeders;

use Modules\UserManagement\Infrastructure\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 執行各模組的資料填充
        $this->call([
            // 先執行 Shared 模組的基礎資料
            \Modules\Shared\Database\Seeders\SharedDatabaseSeeder::class,
            
            // 再執行各業務模組的資料填充
            \Modules\UserManagement\Database\Seeders\UserManagementDatabaseSeeder::class,
            \Modules\CampusManagement\Database\Seeders\CampusManagementDatabaseSeeder::class,
            \Modules\CourseManagement\Database\Seeders\CourseManagementDatabaseSeeder::class,
            \Modules\AttendanceManagement\Database\Seeders\AttendanceManagementDatabaseSeeder::class,
            \Modules\FinancialManagement\Database\Seeders\FinancialManagementDatabaseSeeder::class,
            \Modules\SystemAdministration\Database\Seeders\SystemAdministrationDatabaseSeeder::class,
        ]);
    }
}
