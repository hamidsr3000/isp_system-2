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
        Schema::create('isp_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('isp_package_id')->constrained('isp_packages');

            $table->decimal('base_price', 10, 2)->default(0)->comment('قیمت پایه بسته');
            $table->decimal('custom_price', 10, 2)->nullable()->comment('قیمت سفارشی');
            $table->decimal('discount', 10, 2)->default(0)->comment('تخفیف');
            $table->decimal('price', 10, 2)->comment('قیمت نهایی فروش');
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('due_amount', 10, 2)->default(0);
            $table->decimal('free_data', 10, 2)->default(0)->comment('حجم رایگان');

            $table->date('start_date');
            $table->date('end_date');
            $table->string('status')->default('active'); // active, expired, cancelled
            $table->text('notes')->nullable();
            
            $table->timestamps();
            $table->softDeletes(); // <-- [اصلاح شده] ستون حذف نرم اضافه شد
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('isp_subscriptions');
    }
};