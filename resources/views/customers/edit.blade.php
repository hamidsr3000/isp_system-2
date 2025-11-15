<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('ویرایش مشتری') }}: {{ $customer->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('customers.update', $customer->id) }}" method="POST" x-data="{ customer_type: '{{ old('customer_type', $customer->customer_type) }}' }">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block font-medium text-sm text-gray-700">نام مشتری (اجباری)</label>
                                <input id="name" name="name" type="text" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('name', $customer->name) }}" required>
                            </div>

                            <div>
                                <label for="phone" class="block font-medium text-sm text-gray-700">تلفن</label>
                                <input id="phone" name="phone" type="text" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('phone', $customer->phone) }}">
                            </div>

                            <div>
                                <label for="email" class="block font-medium text-sm text-gray-700">ایمیل</label>
                                <input id="email" name="email" type="email" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('email', $customer->email) }}">
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="address" class="block font-medium text-sm text-gray-700">آدرس</label>
                            <textarea id="address" name="address" rows="3" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">{{ old('address', $customer->address) }}</textarea>
                        </div>

                        <hr class="my-6">

                        <h3 class="text-lg font-medium text-gray-900 mb-4">اطلاعات ISP</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="customer_type" class="block font-medium text-sm text-gray-700">نوع مشتری</label>
                                <select id="customer_type" name="customer_type" x-model="customer_type" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                                    <option value="general" {{ $customer->customer_type == 'general' ? 'selected' : '' }}>متفرقه (General)</option>
                                    <option value="isp_subscriber" {{ $customer->customer_type == 'isp_subscriber' ? 'selected' : '' }}>مشترک ISP (ISP Subscriber)</option>
                                </select>
                            </div>

                            <div x-show="customer_type === 'isp_subscriber'">
                                <label for="isp_username" class="block font-medium text-sm text-gray-700">نام کاربری اینترنت</label>
                                <input id="isp_username" name="isp_username" type="text" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('isp_username', $customer->isp_username) }}">
                            </div>

                            <div>
                                <label for="product_balance" class="block font-medium text-sm text-gray-700">بدهی کالا</label>
                                <input id="product_balance" name="product_balance" type="number" step="any" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('product_balance', $customer->product_balance) }}">
                            </div>
                            <div x-show="customer_type === 'isp_subscriber'">
                                <label for="internet_balance" class="block font-medium text-sm text-gray-700">بدهی اینترنت</label>
                                <input id="internet_balance" name="internet_balance" type="number" step="any" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('internet_balance', $customer->internet_balance) }}">
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                بروزرسانی مشتری
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>