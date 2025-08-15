<?php

namespace Modules\CourseManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\CourseManagement\Domain\Entities\Course;
use Modules\UserManagement\Infrastructure\Models\User;
use Modules\CampusManagement\Infrastructure\Models\Campus;

class CourseManagementDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 取得教師和校區
        $teacher = User::where('role', 'teacher')->first();
        $campus = Campus::first();
        
        if (!$teacher || !$campus) {
            return;
        }
        
        // 建立測試課程
        $courses = [
            [
                'name' => '基礎芭蕾',
                'description' => '適合初學者的芭蕾基礎課程',
                'teacher_id' => $teacher->id,
                'campus_id' => $campus->id,
                'max_students' => 15,
                'price' => 3000.00,
                'duration_minutes' => 90,
                'level' => 'beginner',
                'status' => 'active'
            ],
            [
                'name' => '現代舞',
                'description' => '現代舞技巧與表現力訓練',
                'teacher_id' => $teacher->id,
                'campus_id' => $campus->id,
                'max_students' => 12,
                'price' => 3500.00,
                'duration_minutes' => 120,
                'level' => 'intermediate',
                'status' => 'active'
            ],
            [
                'name' => '街舞',
                'description' => '街舞基礎與編舞技巧',
                'teacher_id' => $teacher->id,
                'campus_id' => $campus->id,
                'max_students' => 20,
                'price' => 2800.00,
                'duration_minutes' => 90,
                'level' => 'beginner',
                'status' => 'active'
            ]
        ];
        
        foreach ($courses as $courseData) {
            Course::create($courseData);
        }
    }
}
