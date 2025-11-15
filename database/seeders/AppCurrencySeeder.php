<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema; // اطمینان حاصل کنید که این خط وجود دارد

class AppCurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // --- شروع اصلاحیه ---
        // بررسی کلید خارجی را موقتاً غیرفعال کن
        Schema::disableForeignKeyConstraints();
        // --- پایان اصلاحیه ---

        // پاک کردن داده‌های قبلی برای جلوگیری از تکرار
        DB::table('currencies')->truncate();

        // درج مستقیم داده‌ها با استفاده از DB facade
        DB::table('currencies')->insert([
            [
                'name' => 'افغانی',
                'code' => 'AFN',
                'symbol' => '؋',
                'format' => '1,0.00 ؋',
                'exchange_rate' => 1.00,
                'active' => 1,
                'default' => 1, // ارز پایه سیستم
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'دالر آمریکا',
                'code' => 'USD',
                'symbol' => '$',
                'format' => '$1,0.00',
                'exchange_rate' => 70.00, // نرخ تبادل نمونه
                'active' => 1,
                'default' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'تومان ایران',
                'code' => 'IRR',
                'symbol' => 'IRR',
                'format' => '1,0.00 IRR',
                'exchange_rate' => 0.0015, // نرخ تبادل نمونه
                'active' => 1,
                'default' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'کلدار پاکستان',
                'code' => 'PKR',
                'symbol' => 'Rs',
                'format' => '1,0.00 Rs',
                'exchange_rate' => 0.40, // نرخ تبادل نمونه
                'active' => 1,
                'default' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // --- شروع اصلاحیه ---
        // بررسی کلید خارجی را دوباره فعال کن
        Schema::enableForeignKeyConstraints();
        // --- پایان اصلاحیه ---
    }
}