<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('ویرایش هزینه') }}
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

                    <form action="{{ route('expenses.update', $expense->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="date" class="block font-medium text-sm text-gray-700">تاریخ هزینه (اجباری)</label>
                                <input id="date" name="date" type="date" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('date', $expense->date->format('Y-m-d')) }}" required>
                            </div>

                            <div>
                                <label for="amount" class="block font-medium text-sm text-gray-700">مبلغ هزینه (اجباری)</label>
                                <input id="amount" name="amount" type="number" step="any" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('amount', $expense->amount) }}" required>
                            </div>

                            <div>
                                <label for="account_id" class="block font-medium text-sm text-gray-700">پرداخت از حساب/صندوق (اجباری)</label>
                                <select id="account_id" name="account_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                                    <option value="">یک حساب انتخاب کنید...</option>
                                    @foreach ($accounts as $account)
                                        <option value="{{ $account->id }}" {{ old('account_id', $expense->account_id) == $account->id ? 'selected' : '' }}>
                                            {{ $account->name }} (موجودی: {{ number_format($account->current_balance, 0) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="expense_category_id" class="block font-medium text-sm text-gray-700">دسته‌بندی هزینه (اجباری)</label>
                                <select id="expense_category_id" name="expense_category_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                                    <option value="">یک دسته‌بندی انتخاب کنید...</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('expense_category_id', $expense->expense_category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label for="description" class="block font-medium text-sm text-gray-700">توضیحات (اجباری)</label>
                                <textarea id="description" name="description" rows="3" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>{{ old('description', $expense->description) }}</textarea>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                بروزرسانی هزینه
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>