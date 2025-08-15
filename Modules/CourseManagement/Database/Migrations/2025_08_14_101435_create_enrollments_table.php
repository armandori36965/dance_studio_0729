<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->uuid('id')->primary()->comment('報名ID');
            $table->unsignedBigInteger('course_id')->comment('課程ID');
            $table->unsignedBigInteger('student_id')->comment('學生ID');
            $table->enum('status', ['active', 'cancelled', 'completed'])->default('active')->comment('報名狀態');
            $table->timestamp('enrolled_at')->comment('報名時間');
            $table->timestamp('cancelled_at')->nullable()->comment('取消時間');
            $table->text('cancellation_reason')->nullable()->comment('取消原因');
            $table->timestamps();

            // 添加索引以提升查詢效能
            $table->index(['course_id', 'status']); // 課程報名查詢
            $table->index(['student_id', 'status']); // 學生報名查詢
            $table->index(['course_id', 'student_id']); // 唯一性檢查
            $table->index('enrolled_at'); // 時間排序查詢

            // 外鍵約束
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');

            // 唯一約束：同一學生不能重複報名同一課程
            $table->unique(['course_id', 'student_id'], 'unique_course_student_enrollment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
