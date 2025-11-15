<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorController extends Controller
{
    /**
     * لیست تمام تامین‌کنندگان را نمایش می‌دهد
     */
    public function index()
    {
        $vendors = Vendor::latest()->paginate(10);
        return view('vendors.index', compact('vendors'));
    }

    /**
     * فرم ایجاد تامین‌کننده جدید را نمایش می‌دهد
     */
    public function create()
    {
        return view('vendors.create');
    }

    /**
     * تامین‌کننده جدید را در دیتابیس ذخیره می‌کند
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:vendors',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        $validatedData['user_id'] = Auth::id();
        Vendor::create($validatedData);

        return redirect()->route('vendors.index')
                         ->with('success', 'تامین‌کننده جدید با موفقیت ایجاد شد.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vendor $vendor)
    {
        // فعلا نیازی به این متد نداریم
    }

    /**
     * فرم ویرایش تامین‌کننده را نمایش می‌دهد
     */
    public function edit(Vendor $vendor)
    {
        return view('vendors.edit', compact('vendor'));
    }

    /**
     * تغییرات تامین‌کننده را در دیتابیس ذخیره می‌کند
     */
    public function update(Request $request, Vendor $vendor)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:vendors,name,' . $vendor->id,
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        $vendor->update($validatedData);

        return redirect()->route('vendors.index')
                         ->with('success', 'تامین‌کننده با موفقیت بروزرسانی شد.');
    }

    /**
     * تامین‌کننده را حذف می‌کند
     */
    public function destroy(Vendor $vendor)
    {
        try {
            $vendor->delete();
            return redirect()->route('vendors.index')
                             ->with('success', 'تامین‌کننده با موفقیت حذف شد.');
        } catch (\Exception $e) {
            return redirect()->route('vendors.index')
                             ->with('error', 'خطا: این تامین‌کننده قابل حذف نیست (احتمالا در فاکتور خریدی استفاده شده است).');
        }
    }
}