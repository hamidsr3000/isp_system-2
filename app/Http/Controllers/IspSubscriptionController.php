<?php

namespace App\Http\Controllers; // <-- [اصلاح شده] خطای سینتکس {} برطرف شد

use App\Models\IspSubscription;
use App\Models\Customer;
use App\Models\IspPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class IspSubscriptionController extends Controller
{
    /**
     * [کد بازنویسی شده]
     * رفع خطای "Ambiguous column: price"
     */
    public function index(Request $request)
    {
        $request->validate([
            'search_customer_name' => 'nullable|string',
            'search_isp_username' => 'nullable|string',
            'search_package_name' => 'nullable|string',
            'status' => 'nullable|string|in:active,expired,cancelled',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // کوئری پایه با Eager Loading
        $query = IspSubscription::with(['customer', 'ispPackage']);

        // [اصلاح شده] از Join استفاده نمی کنیم،
        // به جای آن از whereHas برای فیلتر کردن روابط استفاده می کنیم
        // این کار کوئری را خواناتر و خطای ابهام را ۱۰۰٪ حل می کند.

        // فیلتر بر اساس نام مشتری
        if ($request->filled('search_customer_name')) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->search_customer_name . '%');
            });
        }

        // فیلتر بر اساس نام کاربری اینترنت
        if ($request->filled('search_isp_username')) {
            $query->whereHas('customer', function ($q) use ($request) {
                // فرض می کنیم ستون isp_username در جدول customers وجود دارد
                // (بر اساس اصلاحی که در مرحله قبل در مایگریشن اعمال کردیم)
                $q->where('isp_username', 'LIKE', '%' . $request->search_isp_username . '%');
            });
        }

        // فیلتر بر اساس نام بسته
        if ($request->filled('search_package_name')) {
            $query->whereHas('ispPackage', function ($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->search_package_name . '%');
            });
        }

        // فیلتر بر اساس وضعیت
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // فیلتر بر اساس بازه زمانی
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
            // جستجو بر اساس تاریخ شروع اشتراک
            $query->whereBetween('start_date', [$startDate, $endDate]);
        }

        $subscriptions = $query->latest('start_date')->paginate(20)->appends($request->query());

        return view('isp_subscriptions.index', compact('subscriptions'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $packages = IspPackage::orderBy('name')->get();
        return view('isp_subscriptions.create', compact('customers', 'packages'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // [اصلاح شده] اعتبارسنجی بر اساس فیلدهای جدید مدل
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'isp_package_id' => 'required|exists:isp_packages,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|string|in:active,expired,cancelled',
            
            // فیلدهای مالی
            'base_price' => 'required|numeric|min:0',
            'custom_price' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'free_data' => 'nullable|numeric|min:0',
            
            // قیمت نهایی (محاسبه شده یا دستی)
            'price' => 'required|numeric|min:0', // این باید final_price باشد
            'paid_amount' => 'required|numeric|min:0|lte:price',
            'notes' => 'nullable|string',
        ]);

        // محاسبه due_amount
        $data = $request->all();
        $data['due_amount'] = $data['price'] - $data['paid_amount'];

        IspSubscription::create($data);

        // TODO: در آینده، اینجا باید یک سند حسابداری (Journal Entry) ثبت شود
        // تا حساب مشتری بدهکار گردد.

        return redirect()->route('isp_subscriptions.index')
                         ->with('success', __('Subscription created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(IspSubscription $ispSubscription)
    {
        $ispSubscription->load(['customer', 'ispPackage']);
        return view('isp_subscriptions.show', compact('ispSubscription'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(IspSubscription $ispSubscription)
    {
        // این متد باید بر اساس "نیاز کلیدی ۴" شما (ویرایش اشتراک‌های قدیمی) کار کند
        $customers = Customer::orderBy('name')->get();
        $packages = IspPackage::orderBy('name')->get();
        return view('isp_subscriptions.edit', compact('ispSubscription', 'customers', 'packages'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, IspSubscription $ispSubscription)
    {
        // [اصلاح شده] اعتبارسنجی بر اساس فیلدهای جدید مدل
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'isp_package_id' => 'required|exists:isp_packages,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|string|in:active,expired,cancelled',
            
            // فیلدهای مالی
            'base_price' => 'required|numeric|min:0',
            'custom_price' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'free_data' => 'nullable|numeric|min:0',

            'price' => 'required|numeric|min:0', // این باید final_price باشد
            'paid_amount' => 'required|numeric|min:0|lte:price',
            'notes' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['due_amount'] = $data['price'] - $data['paid_amount'];

        $ispSubscription->update($data);

        // TODO: در آینده، اینجا باید سند حسابداری مربوطه را "اصلاح" کنیم.

        return redirect()->route('isp_subscriptions.index')
                         ->with('success', __('Subscription updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IspSubscription $ispSubscription)
    {
        // [اصلاح شده] استفاده از حذف نرم
        $ispSubscription->delete(); // Soft Deletes

        // TODO: در آینده، شاید لازم باشد سند حسابداری مربوطه را کنسل کنیم.

        return redirect()->route('isp_subscriptions.index')
                         ->with('success', __('Subscription deleted successfully.'));
    }
}