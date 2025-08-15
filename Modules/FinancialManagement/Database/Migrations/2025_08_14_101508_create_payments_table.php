<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 建立付款表
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->comment('付款人ID');
            $table->foreignId('course_id')->constrained('courses')->comment('課程ID');
            $table->decimal('amount', 10, 2)->comment('付款金額');
            $table->enum('payment_method', ['cash', 'credit_card', 'bank_transfer', 'online'])->comment('付款方式');
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded'])->default('pending')->comment('付款狀態');
            $table->string('transaction_id')->nullable()->comment('交易編號');
            $table->text('notes')->nullable()->comment('備註');
            $table->timestamp('paid_at')->nullable()->comment('付款時間');
            $table->foreignId('processed_by')->nullable()->constrained('users')->comment('處理人員');
            $table->timestamps();
            
            // 索引
            $table->index(['user_id', 'course_id', 'status']);
            $table->index(['transaction_id']);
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
