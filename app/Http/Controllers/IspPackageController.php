<?php

namespace App\Http\Controllers; // <-- [تصحیح شده] خطای namespace حل شده

use App\Models\IspPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule; // <-- [تصحیح شده] کلاس Rule اضافه شده

class IspPackageController extends Controller
{
    /**
     * لیست تمام بسته‌های اینترنت را نمایش می‌دهد
     */
    public function index()
    {
        $packages = IspPackage::latest()->paginate(10);
        return view('isp_packages.index', compact('packages'));
    }

    /**
     * فرم ایجاد بسته جدید را نمایش می‌دهد
     */
    public function create()
    {
        // در حال حاضر دسته‌بندی نداریم، در آینده اضافه می‌شود
        return view('isp_packages.create');
    }

    /**
     * بسته جدید را در دیتابیس ذخیره می‌کند
     */
    public function store(Request $request)
    {
        // [تصحیح شده] قانون 'unique' به روش صریح و امن تغییر کرد
        $validatedData = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('isp_packages') // <-- این روش صحیح و امن است
            ],
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'download_speed_mb' => 'required|integer|min:0',
            'upload_speed_mb' => 'required|integer|min:0',
            'data_limit_gb' => 'required|integer|min:0',
            'duration_days' => 'required|integer|min:1',
        ]);

        $validatedData['user_id'] = Auth::id();
        IspPackage::create($validatedData);

        return redirect()->route('isp-packages.index')
                         ->with('success', 'بسته اینترنت جدید با موفقیت ایجاد شد.');
    }

    /**
     * Display the specified resource.
     */
    public function show(IspPackage $ispPackage)
    {
        // فعلا نیازی به این متد نداریم
    }

    /**
     * فرم ویرایش بسته را نمایش می‌دهد
     */
    public function edit(IspPackage $ispPackage)
    {
        $package = $ispPackage;
        return view('isp_packages.edit', compact('package'));
    }

    /**
     * تغییرات بسته را در دیتابیس ذخیره می‌کند
     */
    public function update(Request $request, IspPackage $ispPackage)
    {
        // [تصحیح شده] قانون 'unique' در اینجا هم بروزرسانی شد
        $validatedData = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('isp_packages')->ignore($ispPackage->id) // نادیده گرفتن ردیف فعلی
            ],
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'download_speed_mb' => 'required|integer|min:0',
            'upload_speed_mb' => 'required|integer|min:0',
            'data_limit_gb' => 'required|integer|min:0',
            'duration_days' => 'required|integer|min:1',
        ]);

        $ispPackage->update($validatedData);

        return redirect()->route('isp-packages.index')
                         ->with('success', 'بسته اینترنت با موفقیت بروزرسانی شد.');
    }

    /**
     * بسته اینترنت را حذف می‌کند
     */
    public function destroy(IspPackage $ispPackage)
    {
        try {
            $ispPackage->delete();
            return redirect()->route('isp-packages.index')
                             ->with('success', 'بسته اینترنت با موفقیت حذف شد.');
        } catch (\Exception $e) {
            return redirect()->route('isp-packages.index')
                             ->with('error', 'خطا: این بسته قابل حذف نیست (احتمالا مشتریانی از آن استفاده می‌کنند).');
        }
    }
}