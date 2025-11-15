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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('father_name')->nullable();
            
            // [اصلاح شده] ستون isp_username بر اساس نیازمندی ها اضافه شد
            $table->string('isp_username')->unique()->nullable()->comment('نام کاربری اینترنت مشتری');

            $table->string('phone')->nullable();
            $table->string('email')->nullable()->unique();
            $table->text('address')->nullable();
            $table->string('google_map_location')->nullable();

            // این ستون ها بعداً توسط ماژول حسابداری جایگزین می شوند
            $table->decimal('internet_balance', 10, 2)->default(0);
            $table->decimal('product_balance', 10, 2)->default(0);
            
            $table->timestamps();
            $table->softDeletes(); // [جدید] برای حذف نرم اضافه شد
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};