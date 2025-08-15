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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->uuid('event_id')->unique(); // 事件唯一 ID
            $table->string('event_type'); // 事件類型
            $table->string('aggregate_type'); // 聚合類型
            $table->string('aggregate_id'); // 聚合 ID
            $table->integer('version'); // 版本號
            $table->json('event_data'); // 事件資料
            $table->json('metadata')->nullable(); // 元資料
            $table->timestamp('occurred_at'); // 發生時間
            $table->timestamps();

            // 索引
            $table->index(['aggregate_type', 'aggregate_id']);
            $table->index(['event_type', 'occurred_at']);
            $table->index(['version', 'aggregate_id']);
            $table->unique(['aggregate_type', 'aggregate_id', 'version']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
