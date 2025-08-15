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
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // 設定鍵
            $table->text('value'); // 設定值
            $table->string('type')->default('string'); // 值類型（string, integer, boolean, json）
            $table->string('group')->default('general'); // 設定群組
            $table->text('description')->nullable(); // 描述
            $table->boolean('is_public')->default(false); // 是否公開（前端可見）
            $table->boolean('is_encrypted')->default(false); // 是否加密
            $table->string('module')->nullable(); // 所屬模組
            $table->timestamps();

            // 索引
            $table->index(['group', 'key']);
            $table->index(['module', 'key']);
            $table->index(['is_public', 'key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
