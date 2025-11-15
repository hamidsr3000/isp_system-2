<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Reports Menu') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <h3 class="text-lg font-medium mb-4">{{ __('Financial & Accounting Reports') }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        
                        <a href="{{ route('reports.daily_summary') }}" class="block p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow hover:bg-gray-200 dark:hover:bg-gray-600">
                            <h4 class="font-semibold">{{ __('Daily Summary') }}</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('View daily income and expenses.') }}</p>
                        </a>

                        <a href="{{ route('reports.account_ledger') }}" class="block p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow hover:bg-gray-200 dark:hover:bg-gray-600">
                            <h4 class="font-semibold">{{ __('Account Ledger') }}</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('View transactions for a specific account.') }}</p>
                        </a>

                        <a href="{{ route('reports.cash_receipts') }}" class="block p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow hover:bg-gray-200 dark:hover:bg-gray-600">
                            <h4 class="font-semibold">{{ __('Cash Receipts') }}</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('View all payments received from customers.') }}</p>
                        </a>

                    </div>

                    <hr class="my-6 border-gray-200 dark:border-gray-700">

                    <h3 class="text-lg font-medium mb-4">{{ __('CRM & ISP Reports') }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        
                        <a href="{{ route('reports.customer_debts') }}" class="block p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow hover:bg-gray-200 dark:hover:bg-gray-600">
                            <h4 class="font-semibold">{{ __('Customer Debts') }}</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('List of all customers with outstanding balance.') }}</p>
                        </a>

                        <a href="{{ route('reports.activated_packages') }}" class="block p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow hover:bg-gray-200 dark:hover:bg-gray-600">
                            <h4 class="font-semibold">{{ __('Activated Packages') }}</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('History of all activated ISP subscriptions.') }}</p>
                        </a>

                    </div>

                    <hr class="my-6 border-gray-200 dark:border-gray-700">

                    <h3 class="text-lg font-medium mb-4">{{ __('Inventory Reports') }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        
                        <a href="{{ route('reports.stock_status') }}" class="block p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow hover:bg-gray-200 dark:hover:bg-gray-600">
                            <h4 class="font-semibold">{{ __('Stock Status') }}</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('Current stock levels across all sites.') }}</p>
                        </a>

                        <a href="{{ route('reports.purchase_history') }}" class="block p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow hover:bg-gray-200 dark:hover:bg-gray-600">
                            <h4 class="font-semibold">{{ __('Purchase History') }}</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('History of all item purchases.') }}</p>
                        </a>

                        <a href="{{ route('reports.sale_history') }}" class="block p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow hover:bg-gray-200 dark:hover:bg-gray-600">
                            <h4 class="font-semibold">{{ __('Sale History') }}</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('History of all item sales.') }}</p>
                        </a>

                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>