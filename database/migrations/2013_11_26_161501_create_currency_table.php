<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema; // اطمینان از وجود این خط

class CreateCurrencyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('currencies', function (Blueprint $table) {
            
            // --- این خط تغییر کرده است ---
            $table->id(); // این دستور ستون 'id' را از نوع BIGINT می‌سازد
            // ---------------------------

            $table->string('name');
            $table->string('code', 10)->index();
            $table->string('symbol', 25);
            $table->string('format', 50);
            $table->string('exchange_rate');
            $table->boolean('active')->default(false);
            $table->boolean('default')->default(false); // این ستون از مرحله قبل وجود دارد و صحیح است
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('currencies'); // استفاده از dropIfExists برای اطمینان
    }
}