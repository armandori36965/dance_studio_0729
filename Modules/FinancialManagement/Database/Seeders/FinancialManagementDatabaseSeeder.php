<?php

namespace Modules\FinancialManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\FinancialManagement\Domain\Entities\Payment;
use Modules\Shared\Domain\Entities\User;
use Modules\CourseManagement\Domain\Entities\Course;
use Carbon\Carbon;

class FinancialManagementDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 取得學生和課程
        $student = User::where('role', 'student')->first();
        $course = Course::first();
        
        if (!$student || !$course) {
            return;
        }
        
        // 建立測試付款記錄
        $payments = [
            [
                'user_id' => $student->id,
                'course_id' => $course->id,
                'amount' => 3000.00,
                'payment_method' => 'credit_card',
                'status' => 'completed',
                'notes' => '基礎芭蕾課程費用',
                'paid_at' => Carbon::now()->subDays(5)
            ],
            [
                'user_id' => $student->id,
                'course_id' => $course->id,
                'amount' => 3500.00,
                'payment_method' => 'bank_transfer',
                'status' => 'completed',
                'notes' => '現代舞課程費用',
                'paid_at' => Carbon::now()->subDays(3)
            ],
            [
                'user_id' => $student->id,
                'course_id' => $course->id,
                'amount' => 2800.00,
                'payment_method' => 'cash',
                'status' => 'completed',
                'notes' => '街舞課程費用',
                'paid_at' => Carbon::now()->subDays(1)
            ]
        ];
        
        foreach ($payments as $paymentData) {
            Payment::create($paymentData);
        }
    }
}
