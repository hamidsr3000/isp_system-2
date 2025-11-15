<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('نمایش جزئیات هزینه') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <div class="flex justify-between mb-6">
                        <a href="{{ route('expenses.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-400 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500">
                            &larr; بازگشت به لیست
                        </a>
                        <a href="{{ route('expenses.edit', $expense->id) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                            ویرایش این هزینه
                        </a>
                    </div>

                    <h3 class="text-lg font-medium text-gray-900 mb-4">جزئیات هزینه</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block font-medium text-sm text-gray-700">تاریخ هزینه</label>
                            <p class="mt-1 p-2 block w-full bg-gray-100 rounded-md shadow-sm border-gray-300">
                                {{ $expense->date->format('Y-m-d') }}
                            </p>
                        </div>

                        <div>
                            <label class="block font-medium text-sm text-gray-700">مبلغ هزینه</label>
                            <p class="mt-1 p-2 block w-full bg-gray-100 rounded-md shadow-sm border-gray-300 font-bold text-red-600">
                                {{ number_format($expense->amount, 0) }}
                            </p>
                        </div>

                        <div>
                            <label class="block font-medium text-sm text-gray-700">پرداخت از حساب/صندوق</label>
                            <p class="mt-1 p-2 block w-full bg-gray-100 rounded-md shadow-sm border-gray-300">
                                {{ $expense->account?->name ?? '---' }}
                            </p>
                        </div>

                        <div>
                            <label class="block font-medium text-sm text-gray-700">دسته‌بندی هزینه</label>
                            <p class="mt-1 p-2 block w-full bg-gray-100 rounded-md shadow-sm border-gray-300">
                                {{ $expense->category?->name ?? '---' }}
                            </p>
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <label class="block font-medium text-sm text-gray-700">توضیحات</label>
                            <p class="mt-1 p-2 block w-full bg-gray-100 rounded-md shadow-sm border-gray-300 min-h-[100px]">
                                {{ $expense->description }}
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>