<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('دریافت پرداخت از مشتری') }}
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
                    @if (session('error'))
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('customer-payments.store') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="customer_id" class="block font-medium text-sm text-gray-700">مشتری (اجباری)</label>
                                <select id="customer_id" name="customer_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                                    <option value="">یک مشتری انتخاب کنید...</option>
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }} (بدهی کل: {{ number_format($customer->total_balance, 0) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="account_id" class="block font-medium text-sm text-gray-700">واریز به حساب/صندوق (اجباری)</label>
                                <select id="account_id" name="account_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                                    <option value="">یک حساب انتخاب کنید...</option>
                                    @foreach ($accounts as $account)
                                        <option value="{{ $account->id }}" {{ old('account_id') == $account->id ? 'selected' : '' }}>
                                            {{ $account->name }} (موجودی: {{ number_format($account->current_balance, 0) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="date" class="block font-medium text-sm text-gray-700">تاریخ پرداخت (اجباری)</label>
                                <input id="date" name="date" type="date" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('date', date('Y-m-d')) }}" required>
                            </div>

                            <div>
                                <label for="amount" class="block font-medium text-sm text-gray-700">مبلغ پرداخت شده (اجباری)</label>
                                <input id="amount" name="amount" type="number" step="any" placeholder="0" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('amount') }}" required>
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label class="block font-medium text-sm text-gray-700">پرداخت بابت (اجباری)</label>
                                <div class="mt-2 space-y-2">
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="payment_for" value="internet_balance" class="rounded border-gray-300 text-indigo-600 shadow-sm" {{ old('payment_for') == 'internet_balance' ? 'checked' : '' }} required>
                                        <span class="ms-2">بدهی اینترنت</span>
                                    </label>
                                    <br>
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="payment_for" value="product_balance" class="rounded border-gray-300 text-indigo-600 shadow-sm" {{ old('payment_for') == 'product_balance' ? 'checked' : '' }} required>
                                        <span class="ms-2">بدهی کالا (انبار)</span>
                                    </label>
                                </div>
                                @error('payment_for')
                                    <span class="text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label for="description" class="block font-medium text-sm text-gray-700">توضیحات (اختیاری)</label>
                                <textarea id="description" name="description" rows="3" placeholder="مثال: پرداخت نقدی بابت فاکتور ۱۲۳" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                ثبت پرداخت
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>