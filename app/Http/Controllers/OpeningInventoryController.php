<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\InventorySite;
use App\Models\Stock;

class OpeningInventoryController extends Controller
{
    /**
     * فرم ثبت موجودی اولیه را نمایش می‌دهد
     */
    public function index()
    {
        // ما به لیست تمام انبارها و تمام کالاها نیاز داریم
        $sites = InventorySite::all();
        $items = Item::orderBy('name')->get();

        return view('opening_inventory.index', compact('sites', 'items'));
    }

    /**
     * داده‌های فرم را برای ثبت موجودی اولیه ذخیره می‌کند
     */
    public function store(Request $request)
    {
        // اعتبارسنجی داده‌های ورودی
        $request->validate([
            'inventory_site_id' => 'required|exists:inventory_sites,id',
            'quantities' => 'required|array', // مطمئن می‌شویم که مقادیر به صورت آرایه ارسال شده‌اند
            'quantities.*' => 'nullable|numeric|min:0', // هر مقدار در آرایه باید عدد مثبت باشد
        ]);

        $site_id = $request->inventory_site_id;

        // حلقه‌ای برای ثبت موجودی هر کالا
        foreach ($request->quantities as $item_id => $quantity) {

            // فقط اگر کاربر مقداری وارد کرده بود، آن را ثبت می‌کنیم
            if (!empty($quantity) && $quantity > 0) {

                // از updateOrCreate استفاده می‌کنیم:
                // اگر این کالا در این انبار از قبل موجودی داشت، آن را آپدیت کن
                // وگرنه، یک ردیف جدید برای آن بساز
                Stock::updateOrCreate(
                    [
                        'item_id' => $item_id,
                        'inventory_site_id' => $site_id
                    ],
                    [
                        'quantity' => $quantity
                    ]
                );
            }
        }

        // بازگشت به همان صفحه همراه با پیام موفقیت
        return redirect()->route('opening.inventory.index')
                         ->with('success', 'موجودی اولیه با موفقیت ثبت شد.');
    }
}