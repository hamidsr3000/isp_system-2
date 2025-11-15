<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ۱. فراخوانی سیدرها
        $this->call([
            AppCurrencySeeder::class, // <-- نام اصلاح شده
            PermissionSeeder::class,
        ]);

        // ۲. ایجاد کاربر ادمین اگر وجود ندارد (روش پیشنهادی شما که قوی‌تر است)
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'], // اگر این ایمیل وجود داشت، آن را پیدا کن
            [
                'name' => 'Admin', // و اگر وجود نداشت، با این مشخصات بساز
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // ۳. تخصیص نقش Super Admin به آن کاربر
        $adminUser->assignRole('Super Admin');
        
        // ۴. اطمینان از اینکه کاربر شماره ۱ (اگر متفاوت بود) هم نقش ادمین دارد
        $user1 = User::find(1);
        if ($user1) {
            $user1->assignRole('Super Admin');
        }
    }
}