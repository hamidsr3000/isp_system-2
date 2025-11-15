<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // [جدید] ریست کردن کش نقش ها و دسترسی ها
        // این کار برای جلوگیری از خطاهای کش در زمان اجرای seeder ضروری است
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // --------------------------------------------------
        // بخش ۱: ایجاد نقش ها (Roles)
        // --------------------------------------------------
        // ما تمام نقش های قدیمی را پاک می کنیم و نقش های جدید را بر اساس
        // نیازمندی های دقیق پروژه new_isp_system ایجاد می کنیم.
        
        // نقش های قدیمی (Admin, User) دیگر وجود ندارند.

        $roleSuperAdmin = Role::create(['name' => 'Super Admin']);
        // Super Admin به طور خودکار تمام دسترسی ها را دریافت می کند (در ادامه تعریف می شود)

        Role::create(['name' => 'Manager']);
        // (مدیر، دسترسی به بخش های مدیریتی و گزارش های کلیدی)

        Role::create(['name' => 'Accountant']);
        // (حسابدار، دسترسی به ماژول مالی و گزارش های مالی)
        
        Role::create(['name' => 'Sales Manager']);
        // (مدیر فروش، دسترسی به CRM، ISP و فروش اقلام)

        Role::create(['name' => 'Inventory Manager']);
        // (مدیر انبار، دسترسی به ماژول انبارداری و خرید)

        Role::create(['name' => 'HR Manager']);
        // (مدیر منابع بشری، دسترسی به HR، حاضری و معاشات)

        Role::create(['name' => 'Technician']);
        // (کارمند فنی، دسترسی محدود به انبار امانی خود و تسک های مربوطه)
        

        // --------------------------------------------------
        // بخش ۲: ایجاد دسترسی ها (Permissions)
        // --------------------------------------------------
        // در این مرحله ما هنوز دسترسی ها را ایجاد *نمی کنیم*.
        // ما دسترسی ها را ماژول به ماژول همزمان با ساخت آن ماژول ایجاد خواهیم کرد.
        // مثال:
        // Permission::create(['name' => 'view customers']);
        // Permission::create(['name' => 'create customers']);
        // $roleSalesManager->givePermissionTo('view customers');

        
        // --------------------------------------------------
        // بخش ۳: ایجاد کاربر Super Admin
        // --------------------------------------------------
        
        // ابتدا بررسی می کنیم که آیا کاربری با این ایمیل وجود دارد یا نه
        $superAdminUser = User::firstOrCreate(
            [
                'email' => 'superadmin@example.com'
            ],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'), // <-- رمز عبور: password
                'email_verified_at' => now(),
            ]
        );

        // تخصیص نقش Super Admin به این کاربر
        $superAdminUser->assignRole($roleSuperAdmin);
    }
}