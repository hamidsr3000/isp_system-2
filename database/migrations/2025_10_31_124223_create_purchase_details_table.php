<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('purchases')->onDelete('cascade'); // اتصال به فاکتور اصلی
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade'); // کالای خریداری شده
            $table->decimal('quantity', 15, 2);
            $table->decimal('unit_price', 15, 2)->comment('قیمت فی واحد');
            $table->decimal('total_price', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_details');
    }
};