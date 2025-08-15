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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('課程名稱');
            $table->text('description')->nullable()->comment('課程描述');
            $table->unsignedBigInteger('teacher_id')->comment('教師ID');
            $table->uuid('campus_id')->comment('校區ID');
            $table->integer('max_students')->default(20)->comment('最大學生數');
            $table->decimal('price', 10, 2)->comment('課程價格');
            $table->integer('duration_minutes')->comment('課程時長（分鐘）');
            $table->enum('level', ['beginner', 'intermediate', 'advanced'])->default('beginner')->comment('課程等級');
            $table->enum('status', ['active', 'inactive', 'cancelled'])->default('active')->comment('課程狀態');
            $table->timestamps();

            // 添加索引以提升查詢效能
            $table->index(['status', 'created_at']); // 常用查詢組合
            $table->index(['teacher_id', 'status']); // 教師課程查詢
            $table->index(['campus_id', 'status']); // 校區課程查詢
            $table->index(['level', 'status']); // 等級課程查詢
            $table->index('created_at'); // 時間排序查詢

            // 外鍵約束
            $table->foreign('teacher_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('campus_id')->references('id')->on('campuses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
