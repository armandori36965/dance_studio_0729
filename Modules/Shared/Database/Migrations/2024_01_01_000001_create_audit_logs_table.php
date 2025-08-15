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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('user_id')->nullable()->index();
            $table->string('action'); // 執行的動作
            $table->string('resource_type'); // 資源類型（如 User, Course）
            $table->string('resource_id')->nullable(); // 資源 ID
            $table->json('old_values')->nullable(); // 修改前的值
            $table->json('new_values')->nullable(); // 修改後的值
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->string('module')->nullable(); // 模組名稱
            $table->text('description')->nullable(); // 描述
            $table->json('metadata')->nullable(); // 額外資料
            $table->timestamps();

            // 索引
            $table->index(['resource_type', 'resource_id']);
            $table->index(['action', 'created_at']);
            $table->index(['module', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
