<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade'); // اتصال به مشتری
            $table->foreignId('inventory_site_id')->constrained('inventory_sites')->onDelete('cascade'); // انباری که کالا از آن خارج می‌شود

            $table->string('sale_number')->unique()->nullable()->comment('شماره فاکتور فروش');
            $table->date('sale_date');
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->decimal('due_amount', 15, 2)->default(0)->comment('مبلغ نسیه (بدهی)');

            $table->enum('status', ['completed', 'pending', 'draft'])->default('completed');
            $table->text('notes')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};