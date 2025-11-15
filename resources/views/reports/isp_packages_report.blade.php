<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('گزارش بسته‌های اینترنت فعال شده') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('reports.isp-packages') }}" method="GET">
                        <div class="flex items-end space-x-4 space-x-reverse">
                            <div>
                                <label for="report_date" class="block font-medium text-sm text-gray-700">انتخاب تاریخ</label>
                                <input id="report_date" name="report_date" type="date" class="block mt-1 rounded-md shadow-sm border-gray-300" value="{{ $date->format('Y-m-d') }}" required>
                            </div>
                            <div>
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                    نمایش گزارش
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <h3 class="text-lg font-medium text-gray-900 mb-4">خلاصه گزارش برای تاریخ: {{ $date->format('Y-m-d') }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-blue-100 border border-blue-300 p-4 rounded-lg shadow-sm">
                    <span class="text-sm text-blue-700">تعداد بسته‌های فعال شده</span>
                    <p class="text-2xl font-bold text-blue-900">{{ number_format($total_packages_sold) }}</p>
                </div>
                <div class="bg-green-100 border border-green-300 p-4 rounded-lg shadow-sm">
                    <span class="text-sm text-green-700">مجموع مبلغ فروش بسته‌ها</span>
                    <p class="text-2xl font-bold text-green-900">{{ number_format($total_sales_amount, 0) }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <h3 class="text-lg font-medium text-gray-900 mb-4">لیست اشتراک‌های فعال شده</h3>

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    مشتری
                                </th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    نام بسته
                                </th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    تاریخ شروع
                                </th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    تاریخ انقضا
                                </th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    مبلغ
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($subscriptions as $sub)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $sub->customer?->name ?? 'مشتری حذف شده' }}
                                        <div class="text-xs text-gray-500">({{ $sub->customer?->isp_username }})</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $sub->ispPackage?->name ?? 'بسته حذف شده' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $sub->start_date->format('Y-m-d') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $sub->end_date->format('Y-m-d') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                        {{ number_format($sub->price, 0) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                        هیچ بسته‌ای در این تاریخ فعال نشده است.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>