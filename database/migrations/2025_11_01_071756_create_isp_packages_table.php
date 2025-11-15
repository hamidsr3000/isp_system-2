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
        Schema::create('isp_packages', function (Blueprint $table) {
            $table->id();
            $table->json('name'); // پشتیبانی از چند زبان
            $table->text('details')->nullable(); // ادغام شده
            $table->decimal('price', 15, 2);
            $table->foreignId('currency_id')->constrained('currencies'); // ارز قیمت
            $table->string('speed_download');
            $table->string('speed_upload');
            $table->string('data_limit_gb'); // حجم به گیگابایت
            $table->integer('duration_days'); // مدت زمان به روز
            $table->decimal('discount', 5, 2)->default(0); // تخفیف
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('isp_packages');
    }
};