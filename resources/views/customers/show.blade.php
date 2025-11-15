<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('پروفایل مشتری') }}: {{ $customer->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <h3 class="text-lg font-medium text-gray-900 mb-4">اطلاعات مشتری</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <span class="text-sm text-gray-500">نام کامل:</span>
                            <p class="text-lg font-semibold">{{ $customer->name }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">تلفن:</span>
                            <p class="text-lg font-semibold">{{ $customer->phone ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">ایمیل:</span>
                            <p class="text-lg font-semibold">{{ $customer->email ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">نوع مشتری:</span>
                            <p class="text-lg font-semibold">{{ $customer->customer_type == 'isp_subscriber' ? 'مشترک ISP' : 'متفرقه' }}</p>
                        </div>
                        @if($customer->isIspSubscriber())
                        <div>
                            <span class="text-sm text-gray-500">نام کاربری ISP:</span>
                            <p class="text-lg font-semibold">{{ $customer->isp_username }}</p>
                        </div>
                        @endif
                        <div class="md:col-span-3">
                            <span class="text-sm text-gray-500">آدرس:</span>
                            <p class="text-lg font-semibold">{{ $customer->address ?? '-' }}</p>
                        </div>
                    </div>

                    <hr class="my-6">

                    <h3 class="text-lg font-medium text-gray-900 mb-4">صورتحساب و بدهی‌ها</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <div class="bg-gray-50 p-4 rounded-lg shadow-sm">
                            <span class="text-sm text-gray-500">بدهی کالا</span>
                            <p class="text-2xl font-bold {{ $customer->product_balance > 0 ? 'text-red-600' : 'text-gray-900' }}">
                                {{ number_format($customer->product_balance, 0) }}
                            </p>
                        </div>

                        @if($customer->isIspSubscriber())
                        <div class="bg-gray-50 p-4 rounded-lg shadow-sm">
                            <span class="text-sm text-gray-500">بدهی اینترنت</span>
                            <p class="text-2xl font-bold {{ $customer->internet_balance > 0 ? 'text-red-600' : 'text-gray-900' }}">
                                {{ number_format($customer->internet_balance, 0) }}
                            </p>
                        </div>
                        @endif

                        <div class="bg-blue-50 p-4 rounded-lg shadow-sm border border-blue-200">
                            <span class="text-sm text-blue-700">مجموع بدهی کل</span>
                            <p class="text-2xl font-bold {{ $customer->total_balance > 0 ? 'text-red-600' : 'text-blue-900' }}">
                                {{ number_format($customer->total_balance, 0) }}
                            </p>
                        </div>
                    </div>

                    <hr class="my-6">

                    <h3 class="text-lg font-medium text-gray-900 mb-4">تاریخچه تراکنش‌ها</h3>
                    <div class="text-center text-gray-500 py-4">
                        (در حال ساخت... لیست فاکتورها، پرداخت‌ها و بسته‌های اینترنت در اینجا نمایش داده خواهد شد)
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>