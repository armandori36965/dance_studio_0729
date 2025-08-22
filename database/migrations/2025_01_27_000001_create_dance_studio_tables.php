<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 執行遷移
     */
    public function up(): void
    {
        // 創建校區表
        Schema::create('campuses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->comment('校區名稱');
            $table->text('address')->comment('校區地址');
            $table->string('phone', 20)->nullable()->comment('聯絡電話');
            $table->string('email', 100)->nullable()->comment('聯絡信箱');
            $table->enum('status', ['active', 'inactive'])->default('active')->comment('狀態');
            $table->text('description')->nullable()->comment('描述');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'created_at']);
        });

        // 創建課程表
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->comment('課程名稱');
            $table->text('description')->nullable()->comment('課程描述');
            $table->enum('level', ['beginner', 'intermediate', 'advanced'])->default('beginner')->comment('難度等級');
            $table->integer('duration')->comment('課程時長（分鐘）');
            $table->decimal('price', 10, 2)->comment('課程價格');
            $table->enum('status', ['active', 'inactive', 'draft'])->default('active')->comment('狀態');
            $table->unsignedBigInteger('campus_id')->comment('所屬校區');
            $table->unsignedBigInteger('teacher_id')->nullable()->comment('授課教師');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('campus_id')->references('id')->on('campuses')->onDelete('cascade');
            $table->foreign('teacher_id')->references('id')->on('users')->onDelete('set null');
            $table->index(['status', 'campus_id']);
        });

        // 創建課程排程表
        Schema::create('course_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_id')->comment('課程ID');
            $table->unsignedBigInteger('campus_id')->comment('校區ID');
            $table->unsignedBigInteger('teacher_id')->nullable()->comment('教師ID');
            $table->enum('day_of_week', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'])->comment('星期');
            $table->time('start_time')->comment('開始時間');
            $table->time('end_time')->comment('結束時間');
            $table->date('start_date')->comment('開始日期');
            $table->date('end_date')->nullable()->comment('結束日期');
            $table->integer('max_students')->default(20)->comment('最大學員數');
            $table->enum('status', ['active', 'inactive', 'cancelled'])->default('active')->comment('狀態');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->foreign('campus_id')->references('id')->on('campuses')->onDelete('cascade');
            $table->foreign('teacher_id')->references('id')->on('users')->onDelete('set null');
            $table->index(['course_id', 'day_of_week', 'status']);
        });

        // 創建學員報名表
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id')->comment('學員ID');
            $table->unsignedBigInteger('course_id')->comment('課程ID');
            $table->unsignedBigInteger('schedule_id')->nullable()->comment('排程ID');
            $table->enum('status', ['active', 'completed', 'cancelled', 'suspended'])->default('active')->comment('狀態');
            $table->date('enrollment_date')->comment('報名日期');
            $table->date('start_date')->comment('開始日期');
            $table->date('end_date')->nullable()->comment('結束日期');
            $table->decimal('paid_amount', 10, 2)->default(0)->comment('已付金額');
            $table->decimal('total_amount', 10, 2)->comment('總金額');
            $table->text('notes')->nullable()->comment('備註');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->foreign('schedule_id')->references('id')->on('course_schedules')->onDelete('set null');
            $table->index(['student_id', 'status']);
            $table->index(['course_id', 'status']);
        });

        // 創建出勤記錄表
        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id')->comment('學員ID');
            $table->unsignedBigInteger('course_id')->comment('課程ID');
            $table->unsignedBigInteger('schedule_id')->nullable()->comment('排程ID');
            $table->date('attendance_date')->comment('出勤日期');
            $table->enum('status', ['present', 'absent', 'late', 'excused'])->default('present')->comment('出勤狀態');
            $table->time('check_in_time')->nullable()->comment('簽到時間');
            $table->time('check_out_time')->nullable()->comment('簽退時間');
            $table->text('notes')->nullable()->comment('備註');
            $table->unsignedBigInteger('recorded_by')->nullable()->comment('記錄人員');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->foreign('schedule_id')->references('id')->on('course_schedules')->onDelete('set null');
            $table->foreign('recorded_by')->references('id')->on('users')->onDelete('set null');
            $table->unique(['student_id', 'course_id', 'attendance_date']);
            $table->index(['attendance_date', 'status']);
        });

        // 創建付款記錄表
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id')->comment('學員ID');
            $table->unsignedBigInteger('enrollment_id')->nullable()->comment('報名ID');
            $table->string('payment_number', 50)->unique()->comment('付款編號');
            $table->decimal('amount', 10, 2)->comment('付款金額');
            $table->enum('payment_method', ['cash', 'credit_card', 'bank_transfer', 'online'])->default('cash')->comment('付款方式');
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded'])->default('pending')->comment('付款狀態');
            $table->date('payment_date')->comment('付款日期');
            $table->text('description')->nullable()->comment('付款說明');
            $table->text('notes')->nullable()->comment('備註');
            $table->unsignedBigInteger('recorded_by')->nullable()->comment('記錄人員');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('enrollment_id')->references('id')->on('enrollments')->onDelete('set null');
            $table->foreign('recorded_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['payment_date', 'status']);
            $table->index(['student_id', 'status']);
        });

        // 創建教室表
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('campus_id')->comment('校區ID');
            $table->string('name', 100)->comment('教室名稱');
            $table->integer('capacity')->comment('容納人數');
            $table->text('description')->nullable()->comment('教室描述');
            $table->enum('status', ['available', 'maintenance', 'inactive'])->default('available')->comment('狀態');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('campus_id')->references('id')->on('campuses')->onDelete('cascade');
            $table->index(['campus_id', 'status']);
        });

        // 創建審計日誌表
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->comment('用戶ID');
            $table->string('action', 100)->comment('操作類型');
            $table->string('table_name', 100)->comment('資料表名稱');
            $table->unsignedBigInteger('record_id')->nullable()->comment('記錄ID');
            $table->json('old_values')->nullable()->comment('舊值');
            $table->json('new_values')->nullable()->comment('新值');
            $table->string('ip_address', 45)->nullable()->comment('IP地址');
            $table->text('user_agent')->nullable()->comment('用戶代理');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->index(['user_id', 'action', 'created_at']);
            $table->index(['table_name', 'record_id']);
        });
    }

    /**
     * 回滾遷移
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('classrooms');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('attendance');
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('course_schedules');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('campuses');
    }
};

