<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Vendor;
use App\Models\InventorySite;
use App\Models\Item;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PurchaseController extends Controller
{
    /**
     * لیست فاکتورهای خرید را نمایش می‌دهد
     */
    public function index()
    {
        $purchases = Purchase::with('vendor', 'site')->latest()->paginate(10);
        return view('purchases.index', compact('purchases'));
    }

    /**
     * فرم ایجاد فاکتور خرید جدید را نمایش می‌دهد
     */
    public function create()
    {
        $vendors = Vendor::orderBy('name')->get();
        $sites = InventorySite::orderBy('name')->get();

        // [تصحیح شده] فیلتر item_type از اینجا هم حذف شد
        $items = Item::orderBy('name')->get();

        return view('purchases.create', compact('vendors', 'sites', 'items'));
    }

    /**
     * فاکتور خرید جدید را در دیتابیس ذخیره می‌کند
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'purchase_date' => 'required|date',
            'vendor_id' => 'required|exists:vendors,id',
            'inventory_site_id' => 'required|exists:inventory_sites,id',
            'purchase_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            $total_amount = 0;
            foreach ($validatedData['items'] as $item) {
                $total_amount += $item['quantity'] * $item['unit_price'];
            }

            $purchase = Purchase::create([
                'vendor_id' => $validatedData['vendor_id'],
                'inventory_site_id' => $validatedData['inventory_site_id'],
                'purchase_date' => $validatedData['purchase_date'],
                'purchase_number' => $validatedData['purchase_number'],
                'notes' => $validatedData['notes'],
                'total_amount' => $total_amount,
                'paid_amount' => 0, 
                'status' => 'received',
                'user_id' => Auth::id(),
            ]);

            foreach ($validatedData['items'] as $itemData) {
                $total_price = $itemData['quantity'] * $itemData['unit_price'];

                $purchase->details()->create([
                    'item_id' => $itemData['item_id'],
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'total_price' => $total_price,
                ]);

                $stock = Stock::firstOrCreate(
                    [
                        'item_id' => $itemData['item_id'],
                        'inventory_site_id' => $validatedData['inventory_site_id']
                    ],
                    ['quantity' => 0] 
                );

                $stock->increment('quantity', $itemData['quantity']);
            }

            DB::commit();

            return redirect()->route('purchases.index')
                             ->with('success', 'فاکتور خرید با موفقیت ثبت شد و موجودی انبار آپدیت شد.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'خطا در ثبت فاکتور: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Purchase $purchase)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Purchase $purchase)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Purchase $purchase)
    {
        //
    }

    /**
     * فاکتور خرید را حذف می‌کند
     */
    public function destroy(Purchase $purchase)
    {
        DB::beginTransaction();

        try {
            foreach ($purchase->details as $detail) {
                $stock = Stock::where('item_id', $detail->item_id)
                              ->where('inventory_site_id', $purchase->inventory_site_id)
                              ->first();

                if ($stock) {
                    $stock->decrement('quantity', $detail->quantity);
                }
            }

            $purchase->delete();
            DB::commit();

            return redirect()->route('purchases.index')
                             ->with('success', 'فاکتور خرید با موفقیت حذف شد و موجودی انبار اصلاح گردید.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('purchases.index')
                             ->with('error', 'خطا در حذف فاکتور: ' . $e->getMessage());
        }
    }
}