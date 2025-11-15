<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Customer;
use App\Models\InventorySite;
use App\Models\Item;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SaleController extends Controller
{
    /**
     * لیست فاکتورهای فروش را نمایش می‌دهد
     */
    public function index()
    {
        $sales = Sale::with('customer', 'site')->latest()->paginate(10);
        return view('sales.index', compact('sales'));
    }

    /**
     * فرم ایجاد فاکتور فروش جدید را نمایش می‌دهد
     */
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $sites = InventorySite::orderBy('name')->get();

        // [تصحیح شده] فیلتر item_type از اینجا حذف شد، چون جدول items
        // اکنون فقط شامل کالاهای فیزیکی است.
        $items = Item::with('stocks') // موجودی‌ها را هم بارگذاری کن
                       ->orderBy('name')
                       ->get();

        return view('sales.create', compact('customers', 'sites', 'items'));
    }

    /**
     * فاکتور فروش جدید را در دیتابیس ذخیره می‌کند
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'sale_date' => 'required|date',
            'customer_id' => 'required|exists:customers,id',
            'inventory_site_id' => 'required|exists:inventory_sites,id',
            'sale_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'paid_amount' => 'nullable|numeric|min:0', // این فیلد را در فرم بعدی اضافه خواهیم کرد
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $site_id = $validatedData['inventory_site_id'];
        $customer_id = $validatedData['customer_id'];

        DB::beginTransaction();

        try {
            // [مهم] بررسی موجودی انبار قبل از هر کاری
            foreach ($validatedData['items'] as $itemData) {
                $item = Item::find($itemData['item_id']);
                $stock = Stock::where('item_id', $itemData['item_id'])
                              ->where('inventory_site_id', $site_id)
                              ->first();

                if (!$stock || $stock->quantity < $itemData['quantity']) {
                    $current_stock = $stock ? $stock->quantity : 0; 
                    throw new \Exception("موجودی کالای '{$item->name}' در انبار کافی نیست. موجودی فعلی: {$current_stock}");
                }
            }

            $total_amount = 0;
            foreach ($validatedData['items'] as $item) {
                $total_amount += $item['quantity'] * $item['unit_price'];
            }

            $paid_amount = $request->paid_amount ?? 0;
            $due_amount = $total_amount - $paid_amount;

            $sale = Sale::create([
                'customer_id' => $customer_id,
                'inventory_site_id' => $site_id,
                'sale_date' => $validatedData['sale_date'],
                'sale_number' => $validatedData['sale_number'],
                'notes' => $validatedData['notes'],
                'total_amount' => $total_amount,
                'paid_amount' => $paid_amount,
                'due_amount' => $due_amount,
                'status' => 'completed',
                'user_id' => Auth::id(),
            ]);

            foreach ($validatedData['items'] as $itemData) {
                $total_price = $itemData['quantity'] * $itemData['unit_price'];

                $sale->details()->create([
                    'item_id' => $itemData['item_id'],
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'total_price' => $total_price,
                ]);

                $stock = Stock::where('item_id', $itemData['item_id'])
                              ->where('inventory_site_id', $site_id)
                              ->first(); // ما از قبل می‌دانیم که موجود است
                $stock->decrement('quantity', $itemData['quantity']);
            }

            $customer = Customer::find($customer_id);
            $customer->increment('product_balance', $due_amount); 

            DB::commit();

            return redirect()->route('sales.index')
                             ->with('success', 'فاکتور فروش با موفقیت ثبت شد. موجودی انبار و بدهی مشتری آپدیت شد.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'خطا در ثبت فاکتور: ' . $e->getMessage());
        }
    }

    /**
     * نمایش جزئیات یک فاکتور فروش
     */
    public function show(Sale $sale)
    {
        $sale->load('details.item', 'customer', 'site');
        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        return redirect()->route('sales.index')->with('error', 'ویرایش فاکتور فروش در حال حاضر پشتیبانی نمی‌شود. لطفا فاکتور را حذف و مجددا صادر کنید.');
    }

    public function update(Request $request, Sale $sale)
    {
        //
    }

    /**
     * حذف فاکتور فروش و اصلاح موجودی و بدهی
     */
    public function destroy(Sale $sale)
    {
        DB::beginTransaction();
        try {
            $customer = $sale->customer;
            $site_id = $sale->inventory_site_id;
            $due_amount = $sale->due_amount; 

            foreach ($sale->details as $detail) {
                $stock = Stock::firstOrCreate(
                    ['item_id' => $detail->item_id, 'inventory_site_id' => $site_id],
                    ['quantity' => 0]
                );
                $stock->increment('quantity', $detail->quantity);
            }

            if ($customer) {
                $customer->decrement('product_balance', $sale->due_amount); // [تصحیح] از due_amount استفاده می‌کنیم
            }

            $sale->delete();
            DB::commit();

            return redirect()->route('sales.index')
                             ->with('success', 'فاکتور فروش با موفقیت حذف شد و موجودی انبار و بدهی مشتری اصلاح گردید.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('sales.index')
                             ->with('error', 'خطا در حذف فاکتور: ' . $e->getMessage());
        }
    }
}