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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->comment('付款人 ID');
            $table->unsignedBigInteger('course_id')->comment('課程 ID');
            $table->decimal('amount', 10, 2)->comment('付款金額');
            $table->enum('payment_method', ['cash', 'credit_card', 'bank_transfer', 'online'])->comment('付款方式');
            $table->enum('status', ['pending', 'paid', 'cancelled', 'failed'])->default('pending')->comment('付款狀態');
            $table->string('transaction_id')->nullable()->comment('交易編號');
            $table->text('notes')->nullable()->comment('備註');
            $table->timestamp('paid_at')->nullable()->comment('付款時間');
            $table->unsignedBigInteger('processed_by')->nullable()->comment('處理人員 ID');
            $table->timestamps();

            // 索引
            $table->index('user_id');
            $table->index('course_id');
            $table->index('status');
            $table->index('payment_method');
            $table->index('paid_at');

            // 外鍵約束
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->foreign('processed_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * 回滾遷移
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
