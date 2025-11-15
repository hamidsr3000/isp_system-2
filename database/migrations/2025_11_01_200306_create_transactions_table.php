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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts');
            $table->string('type'); // income, expense
            $table->decimal('amount', 15, 2);
            $table->foreignId('currency_id')->constrained('currencies'); // ارز تراکنش
            $table->decimal('exchange_rate', 15, 5)->default(1); // نرخ تبدیل
            $table->morphs('related'); // ارتباط با (Payment, Expense, Sale, etc.)
            $table->text('description')->nullable();
            $table->foreignId('user_id')->constrained('users');
            
            // برای هزینه‌ها (ادغام شده)
            $table->foreignId('expense_category_id')->nullable()->constrained('expense_categories');

            $table->timestamp('transaction_date')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};