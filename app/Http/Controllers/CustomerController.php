<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search_name')) {
            $query->where('name', 'LIKE', '%' . $request->search_name . '%');
        }

        if ($request->filled('search_phone')) {
            $query->where('phone', 'LIKE', '%' . $request->search_phone . '%');
        }
        
        // [اصلاح شده] ستون isp_username اکنون در دیتابیس وجود دارد
        if ($request->filled('search_isp_username')) {
            $query->where('isp_username', 'LIKE', '%' . $request->search_isp_username . '%');
        }

        $customers = $query->orderBy('name')->paginate(20)->appends($request->query());

        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // [اصلاح شده] ستون 'customer_type' که در دیتابیس وجود نداشت، حذف شد
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255|unique:customers',
            'address' => 'nullable|string',
            'isp_username' => 'nullable|string|max:100|unique:customers,isp_username', // [اصلاح شده]
            'father_name' => 'nullable|string|max:255',
            'google_map_location' => 'nullable|string|max:255',
        ]);

        $validatedData['internet_balance'] = 0;
        $validatedData['product_balance'] = 0;
        // $validatedData['user_id'] = auth()->id(); // این ستون در دیتابیس شما وجود ندارد

        Customer::create($validatedData);

        return redirect()->route('customers.index')
                         ->with('success', __('Customer created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        // [اصلاح شده] ستون 'customer_type' که در دیتابیس وجود نداشت، حذف شد
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255|unique:customers,email,' . $customer->id,
            'address' => 'nullable|string',
            'isp_username' => 'nullable|string|max:100|unique:customers,isp_username,' . $customer->id, // [اصلاح شده]
            'father_name' => 'nullable|string|max:255',
            'google_map_location' => 'nullable|string|max:255',
        ]);

        $customer->update($validatedData);

        return redirect()->route('customers.index')
                         ->with('success', __('Customer updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        // [اصلاح شده] ستون حذف نرم (softDeletes) در مایگریشن این جدول وجود ندارد
        // $customer->delete();
        
        // فعلا از حذف فیزیکی استفاده می کنیم تا زمانی که مایگریشن اصلاح شود
        // TODO: افزودن softDeletes به مایگریشن customers
        $customer->forceDelete();


        return redirect()->route('customers.index')
                         ->with('success', __('Customer deleted successfully.'));
    }
}