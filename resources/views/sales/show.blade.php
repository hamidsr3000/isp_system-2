<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('نمایش فاکتور فروش') }}: {{ $sale->sale_number ?? $sale->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <div class="mb-4">
                        <a href="{{ route('sales.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-400 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500">
                            &larr; بازگشت به لیست
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div>
                            <span class="text-sm text-gray-500">مشتری</span>
                            <p class="text-lg font-semibold">{{ $sale->customer?->name }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">انبار خروجی</span>
                            <p class="text-lg font-semibold">{{ $sale->site?->name }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">تاریخ فاکتور</span>
                            <p class="text-lg font-semibold">{{ $sale->sale_date }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">شماره فاکتور</span>
                            <p class="text-lg font-semibold">{{ $sale->sale_number ?? '-' }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <span class="text-sm text-gray-500">یادداشت</span>
                            <p class="text-lg font-semibold">{{ $sale->notes ?? '-' }}</p>
                        </div>
                    </div>

                    <hr class="my-6">

                    <h3 class="text-lg font-medium text-gray-900 mb-4">ردیف‌های فاکتور</h3>

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">کالا</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">تعداد</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">قیمت واحد</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">مجموع</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($sale->details as $detail)
                                <tr>
                                    <td class="px-4 py-2">{{ $detail->item?->name }}</td>
                                    <td class="px-4 py-2">{{ $detail->quantity }}</td>
                                    <td class="px-4 py-2">{{ number_format($detail->unit_price, 0) }}</td>
                                    <td class="px-4 py-2">{{ number_format($detail->total_price, 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-6 pt-4 border-t border-gray-200 w-full md:w-1/3 ml-auto space-y-2">
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-900">مجموع کل:</span>
                            <span class="text-sm font-medium text-gray-900 ml-4">{{ number_format($sale->total_amount, 0) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-500">پرداخت شده:</span>
                            <span class="text-sm font-medium text-gray-500 ml-4">{{ number_format($sale->paid_amount, 0) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold text-red-600">مبلغ نسیه (بدهی):</span>
                            <span class="text-lg font-bold text-red-600 ml-4">{{ number_format($sale->due_amount, 0) }}</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>