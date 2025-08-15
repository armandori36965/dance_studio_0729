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
        Schema::create('campuses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 100);
            $table->string('address', 500);
            $table->string('phone', 20);
            $table->string('email', 255);
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'inactive', 'deleted'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            // 索引
            $table->index('name');
            $table->index('status');
            $table->index('created_at');
        });

        // 創建校區用戶關聯表
        Schema::create('campus_user', function (Blueprint $table) {
            $table->uuid('campus_id');
            $table->unsignedBigInteger('user_id');
            $table->timestamps();

            $table->primary(['campus_id', 'user_id']);
            $table->foreign('campus_id')->references('id')->on('campuses')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campus_user');
        Schema::dropIfExists('campuses');
    }
};
