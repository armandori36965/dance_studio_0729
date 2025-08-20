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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payment_id')->comment('付款 ID');
            $table->unsignedBigInteger('student_id')->comment('學生 ID');
            $table->decimal('amount', 10, 2)->comment('發票金額');
            $table->string('invoice_number')->unique()->comment('發票號碼');
            $table->enum('status', ['pending', 'paid', 'overdue', 'cancelled'])->default('pending')->comment('發票狀態');
            $table->date('issue_date')->comment('開立日期');
            $table->date('due_date')->comment('到期日期');
            $table->text('notes')->nullable()->comment('備註');
            $table->timestamps();

            // 索引
            $table->index('payment_id');
            $table->index('student_id');
            $table->index('status');
            $table->index('issue_date');
            $table->index('due_date');

            // 外鍵約束
            $table->foreign('payment_id')->references('id')->on('payments')->onDelete('cascade');
            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * 回滾遷移
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
