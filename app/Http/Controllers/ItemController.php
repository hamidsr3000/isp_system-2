<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\InventoryCategory;
use App\Models\InventoryBrand;
use App\Models\MeasureUnit;
use App\Models\InventorySite; // <-- [جدید] ایمپورت شد
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'search_name' => 'nullable|string',
            'category_id' => 'nullable|exists:inventory_categories,id',
            'brand_id' => 'nullable|exists:inventory_brands,id',
            'unit_id' => 'nullable|exists:measure_units,id',
        ]);

        $query = Item::with(['category', 'brand', 'unit']);

        // فیلتر بر اساس نام
        $query->when($request->filled('search_name'), function ($q) use ($request) {
            $q->where('name', 'LIKE', '%' . $request->search_name . '%');
        });

        // [اصلاح شده] فیلتر بر اساس category_id به inventory_category_id تغییر کرد
        $query->when($request->filled('category_id'), function ($q) use ($request) {
            $q->where('inventory_category_id', $request->category_id);
        });

        // [اصلاح شده] فیلتر بر اساس brand_id به inventory_brand_id تغییر کرد
        $query->when($request->filled('brand_id'), function ($q) use ($request) {
            $q->where('inventory_brand_id', $request->brand_id);
        });

        // [اصلاح شده] فیلتر بر اساس unit_id به measure_unit_id تغییر کرد
        $query->when($request->filled('unit_id'), function ($q) use ($request) {
            $q->where('measure_unit_id', $request->unit_id);
        });

        $items = $query->orderBy('name')->paginate(20)->appends($request->query());

        // داده های لازم برای فرم جستجو
        $categories = InventoryCategory::orderBy('name')->get();
        $brands = InventoryBrand::orderBy('name')->get();
        $units = MeasureUnit::orderBy('name')->get();

        return view('items.index', compact('items', 'categories', 'brands', 'units'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = InventoryCategory::orderBy('name')->get();
        $brands = InventoryBrand::orderBy('name')->get();
        $units = MeasureUnit::orderBy('name')->get();
        $sites = InventorySite::orderBy('name')->get(); // <-- [اصلاح شده] متغیر $sites اضافه شد
        
        // [اصلاح شده] متغیر $sites به ویو پاس داده شد
        return view('items.create', compact('categories', 'brands', 'units', 'sites'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:255|unique:items',
            'inventory_category_id' => 'nullable|exists:inventory_categories,id', // [اصلاح شده]
            'inventory_brand_id' => 'nullable|exists:inventory_brands,id',       // [اصلاح شده]
            'measure_unit_id' => 'nullable|exists:measure_units,id',            // [اصلاح شده]
            'min_stock_level' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Item::create($request->all());

        return redirect()->route('items.index')
                         ->with('success', __('Item created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        $item->load(['category', 'brand', 'unit', 'stocks.site']);
        return view('items.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        $categories = InventoryCategory::orderBy('name')->get();
        $brands = InventoryBrand::orderBy('name')->get();
        $units = MeasureUnit::orderBy('name')->get();
        $sites = InventorySite::orderBy('name')->get(); // <-- [اصلاح شده] متغیر $sites اضافه شد
        
        // [اصلاح شده] متغیر $sites به ویو پاس داده شد
        return view('items.edit', compact('item', 'categories', 'brands', 'units', 'sites'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:255|unique:items,code,' . $item->id,
            'inventory_category_id' => 'nullable|exists:inventory_categories,id', // [اصلاح شده]
            'inventory_brand_id' => 'nullable|exists:inventory_brands,id',       // [اصلاح شده]
            'measure_unit_id' => 'nullable|exists:measure_units,id',            // [اصلاح شده]
            'min_stock_level' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $item->update($request->all());

        return redirect()->route('items.index')
                         ->with('success', __('Item updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        if ($item->stocks()->where('quantity', '>', 0)->exists()) {
            return redirect()->route('items.index')
                             ->with('error', __('Cannot delete item with active stock.'));
        }
        
        $item->delete(); // Soft delete

        return redirect()->route('items.index')
                         ->with('success', __('Item deleted successfully.'));
    }
}