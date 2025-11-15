<?php

namespace App\Http\Controllers;

use App\Models\InventorySite;
use Illuminate\Http\Request;

class InventorySiteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sites = InventorySite::paginate(20);
        return view('inventory_sites.index', compact('sites'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('inventory_sites.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // [اصلاح نهایی] ستون 'description' حذف شد تا با دیتابیس مطابقت داشته باشد
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            // 'description' => 'nullable|string', // این ستون در مایگریشن وجود ندارد
        ]);
        
        // ستون 'user_id' در مایگریشن این جدول وجود ندارد
        // $validatedData['user_id'] = auth()->id(); 

        InventorySite::create($validatedData);

        return redirect()->route('inventory_sites.index')
                         ->with('success', __('Inventory site created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(InventorySite $inventorySite)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InventorySite $inventorySite)
    {
        return view('inventory_sites.edit', compact('inventorySite'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, InventorySite $inventorySite)
    {
        // [اصلاح نهایی] ستون 'description' حذف شد تا با دیتابیس مطابقت داشته باشد
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            // 'description' => 'nullable|string', // این ستون در مایگریشن وجود ندارد
        ]);

        $inventorySite->update($validatedData);

        return redirect()->route('inventory_sites.index')
                         ->with('success', __('Inventory site updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InventorySite $inventorySite)
    {
        // TODO: Check if site has stock before deleting
        $inventorySite->delete();
        return redirect()->route('inventory_sites.index')
                         ->with('success', __('Inventory site deleted successfully.'));
    }
}