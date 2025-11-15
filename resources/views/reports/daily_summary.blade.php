<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daily Summary Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Select Date') }}</h3>
                    <form action="{{ route('reports.daily_summary') }}" method="GET">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="report_date" class="block text-sm font-medium text-gray-700">{{ __('Report Date') }}</label>
                                <input type="date" name="report_date" id="report_date" value="{{ $date->format('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                {{ __('Generate Report') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Report for') }}: {{ $date->format('Y-m-d') }}</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="p-4 bg-green-100 rounded-lg">
                            <div class="text-sm font-medium text-green-800">{{ __('Total Income') }}</div>
                            <div class="text-2xl font-semibold text-green-900">{{ number_format($total_income, 2) }}</div>
                        </div>
                        <div class="p-4 bg-red-100 rounded-lg">
                            <div class="text-sm font-medium text-red-800">{{ __('Total Expense') }}</div>
                            <div class="text-2xl font-semibold text-red-900">{{ number_format($total_expense, 2) }}</div>
                        </div>
                        <div class="p-4 bg-blue-100 rounded-lg">
                            <div class="text-sm font-medium text-blue-800">{{ __('Net Profit') }}</div>
                            <div class="text-2xl font-semibold text-blue-900">{{ number_format($net_profit, 2) }}</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-md font-semibold mb-2">{{ __('Incomes') }}</h4>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Ammount</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Account</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse ($incomes as $income)
                                        <tr>
                                            <td class="px-4 py-2">{{ number_format($income->amount, 2) }}</td>
                                            <td class="px-4 py-2">{{ $income->account->name ?? '' }}</td>
                                            <td class="px-4 py-2">{{ $income->customer->name ?? 'N/A' }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="px-4 py-2 text-center text-gray-500">{{ __('No income recorded.') }}</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div>
                            <h4 class="text-md font-semibold mb-2">{{ __('Expenses') }}</h4>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Account</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse ($expenses as $expense)
                                        <tr>
                                            <td class="px-4 py-2">{{ number_format($expense->amount, 2) }}</td>
                                            <td class="px-4 py-2">{{ $expense->account->name ?? '' }}</td>
                                            <td class="px-4 py-2">{{ $expense->expenseCategory->name ?? 'N/A' }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="px-4 py-2 text-center text-gray-500">{{ __('No expenses recorded.') }}</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>