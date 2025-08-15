<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 建立出勤表
     */
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->comment('學生ID');
            $table->foreignId('course_id')->constrained('courses')->comment('課程ID');
            $table->date('attendance_date')->comment('出勤日期');
            $table->time('check_in_time')->nullable()->comment('簽到時間');
            $table->time('check_out_time')->nullable()->comment('簽退時間');
            $table->enum('status', ['present', 'absent', 'late', 'excused'])->default('absent')->comment('出勤狀態');
            $table->text('notes')->nullable()->comment('備註');
            $table->foreignId('recorded_by')->constrained('users')->comment('記錄人員');
            $table->timestamps();
            
            // 索引
            $table->index(['user_id', 'course_id', 'attendance_date']);
            $table->unique(['user_id', 'course_id', 'attendance_date']);
        });
    }

    /**
     * 回滾遷移
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
