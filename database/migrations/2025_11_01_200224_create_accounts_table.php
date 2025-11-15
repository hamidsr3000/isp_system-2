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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->json('name'); // پشتیبانی از چند زبان
            $table->string('type'); // cash, bank
            $table->decimal('current_balance', 15, 2)->default(0);
            $table->foreignId('currency_id')->constrained('currencies'); // ارز حساب
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};