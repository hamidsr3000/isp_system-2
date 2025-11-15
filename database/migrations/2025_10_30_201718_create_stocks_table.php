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
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();

            // کلیدهای خارجی برای اتصال کالا و انبار
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade');
            $table->foreignId('inventory_site_id')->constrained('inventory_sites')->onDelete('cascade');

            $table->decimal('quantity', 15, 2)->default(0)->comment('تعداد موجودی');

            // این اطمینان می‌دهد که هر کالا در هر انبار فقط یک ردیف موجودی داشته باشد
            $table->unique(['item_id', 'inventory_site_id']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};