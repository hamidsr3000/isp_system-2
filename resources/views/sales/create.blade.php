<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('ثبت فاکتور فروش جدید') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <strong class="font-bold">خطا!</strong>
                            <span class="block sm:inline">لطفا موارد زیر را بررسی کنید:</span>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>- {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('sales.store') }}" method="POST" x-data="saleForm(JSON.parse(decodeURIComponent('{{ rawurlencode($items->keyBy('id')->map(function($item) { $item->stock_by_site = $item->stocks->keyBy('inventory_site_id'); return $item; })->toJson()) }}')))">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div>
                                <label for="sale_date" class="block font-medium text-sm text-gray-700">تاریخ فاکتور (اجباری)</label>
                                <input id="sale_date" name="sale_date" type="date" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('sale_date', date('Y-m-d')) }}" required>
                            </div>
                            <div>
                                <label for="customer_id" class="block font-medium text-sm text-gray-700">مشتری (اجباری)</label>
                                <select id="customer_id" name="customer_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                                    <option value="">انتخاب کنید...</option>
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }} (بدهی: {{ number_format($customer->total_balance, 0) }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="inventory_site_id" class="block font-medium text-sm text-gray-700">انبار خروجی (اجباری)</label>
                                <select id="inventory_site_id" name="inventory_site_id" x-model="selectedSiteId" @change="updateAllStockInfo()" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                                    <option value="">انتخاب کنید...</option>
                                    @foreach ($sites as $site)
                                        <option value="{{ $site->id }}" {{ old('inventory_site_id') == $site->id ? 'selected' : '' }}>{{ $site->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="sale_number" class="block font-medium text-sm text-gray-700">شماره فاکتور (اختیاری)</label>
                                <input id="sale_number" name="sale_number" type="text" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('sale_number') }}">
                            </div>
                            <div>
                                <label for="notes" class="block font-medium text-sm text-gray-700">یادداشت (اختیاری)</label>
                                <input id="notes" name="notes" type="text" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('notes') }}">
                            </div>
                            <div>
                                <label for="paid_amount" class="block font-medium text-sm text-gray-700">مبلغ پرداخت شده (نقدی)</label>
                                <input id="paid_amount" name="paid_amount" type="number" step="any" min="0" x-model.number="paidAmount" @input="calculateGrandTotal()" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('paid_amount', 0) }}">
                            </div>
                        </div>

                        <hr class="my-6">

                        <h3 class="text-lg font-medium text-gray-900 mb-4">ردیف‌های فاکتور</h3>

                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">کالا (موجودی انبار)</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">تعداد</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">قیمت فروش</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">مجموع</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500"></th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <template x-for="(item, index) in invoiceItems" :key="index">
                                    <tr>
                                        <td class="px-2 py-2">
                                            <select :name="'items[' + index + '][item_id]'" x-model="item.item_id" @change="updateStockInfo(index)" class="block w-full rounded-md shadow-sm border-gray-300" required>
                                                <option value="">انتخاب کنید...</option>
                                                @foreach ($items as $item_option)
                                                    <option value="{{ $item_option->id }}">{{ $item_option->name }}</option>
                                                @endforeach
                                            </select>
                                            <template x-if="item.stock_info !== null">
                                                <span class="text-xs text-blue-600" x-text="'موجودی: ' + item.stock_info"></span>
                                            </template>
                                        </td>
                                        <td class="px-2 py-2">
                                            <input :name="'items[' + index + '][quantity]'" type="number" step="any" min="0.01"
                                                   x-model.number="item.quantity" @input="calculateTotal(index)" 
                                                   class="block w-full rounded-md shadow-sm border-gray-300" required>
                                        </td>
                                        <td class="px-2 py-2">
                                            <input :name="'items[' + index + '][unit_price]'" type="number" step="any" min="0"
                                                   x-model.number="item.unit_price" @input="calculateTotal(index)" 
                                                   class="block w-full rounded-md shadow-sm border-gray-300" required>
                                        </td>
                                        <td class="px-2 py-2">
                                            <input type="text" x-model="formatCurrency(item.total)" class="block w-full rounded-md bg-gray-100 border-gray-300" readonly>
                                        </td>
                                        <td class="px-2 py-2">
                                            <button type="button" @click="removeItem(index)" class="text-red-600 hover:text-red-900">
                                                حذف
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>

                        <button type="button" @click="addItem()" class="mt-4 inline-flex items-center px-4 py-2 bg-green-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-400">
                            + افزودن ردیف
                        </button>

                        <div class="mt-6 pt-4 border-t border-gray-200 space-y-2">
                            <div class="flex justify-end items-center">
                                <span class="text-lg font-medium text-gray-900">مجموع کل:</span>
                                <span class="text-lg font-medium text-gray-900 ml-4" x-text="formatCurrency(subTotal)">0</span>
                            </div>
                            <div class="flex justify-end items-center">
                                <span class="text-sm font-medium text-gray-500">پرداخت شده:</span>
                                <span class="text-sm font-medium text-gray-500 ml-4" x-text="formatCurrency(paidAmount)">0</span>
                            </div>
                            <div class="flex justify-end items-center">
                                <span class="text-xl font-bold text-red-600">مبلغ نسیه (بدهی):</span>
                                <span class="text-xl font-bold text-red-600 ml-4" x-text="formatCurrency(grandTotal)">0</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                ذخیره فاکتور
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        function saleForm(itemsData) {
            return {
                itemsData: itemsData, // اطلاعات تمام کالاها و موجودی‌ها
                selectedSiteId: '{{ old('inventory_site_id') }}', // انبار انتخاب شده
                paidAmount: {{ old('paid_amount', 0) }}, // مبلغ پرداخت شده
                invoiceItems: [ // ردیف‌های فعلی فاکتور
                    { item_id: '', quantity: 1, unit_price: 0, total: 0, stock_info: null }
                ],
                subTotal: 0, // مجموع قبل از پرداخت
                grandTotal: 0, // مبلغ نهایی (بدهی)

                // افزودن ردیف جدید
                addItem() {
                    this.invoiceItems.push({ item_id: '', quantity: 1, unit_price: 0, total: 0, stock_info: null });
                },

                // حذف یک ردیف
                removeItem(index) {
                    if (this.invoiceItems.length > 1) {
                        this.invoiceItems.splice(index, 1);
                    }
                    this.calculateGrandTotal();
                },

                // محاسبه مجموع هر ردیف
                calculateTotal(index) {
                    let item = this.invoiceItems[index];
                    item.total = parseFloat(item.quantity) * parseFloat(item.unit_price);

                    // آپدیت قیمت فروش پیش‌فرض در Model کالا (اگر کاربر قیمت را تغییر داد)
                    if (this.itemsData[item.item_id] && item.unit_price > 0) {
                        this.itemsData[item.item_id].sale_price = item.unit_price;
                    }

                    this.calculateGrandTotal();
                },

                // محاسبه مجموع کل فاکتور
                calculateGrandTotal() {
                    this.subTotal = this.invoiceItems.reduce((total, item) => {
                        let rowTotal = parseFloat(item.quantity) * parseFloat(item.unit_price);
                        return total + (isNaN(rowTotal) ? 0 : rowTotal);
                    }, 0);

                    let paid = parseFloat(this.paidAmount);
                    this.grandTotal = this.subTotal - (isNaN(paid) ? 0 : paid);
                },

                // آپدیت اطلاعات موجودی برای یک ردیف
                updateStockInfo(index) {
                    let item = this.invoiceItems[index];
                    if (item.item_id && this.selectedSiteId) {
                        let itemData = this.itemsData[item.item_id];

                        // ست کردن قیمت فروش پیش‌فرض کالا
                        item.unit_price = itemData.sale_price;

                        // پیدا کردن موجودی در انبار انتخابی
                        if (itemData.stock_by_site && itemData.stock_by_site[this.selectedSiteId]) {
                            item.stock_info = itemData.stock_by_site[this.selectedSiteId].quantity;
                        } else {
                            item.stock_info = 0; // موجودی صفر است
                        }
                    } else {
                        item.stock_info = null;
                    }
                    this.calculateTotal(index);
                },

                // آپدیت اطلاعات موجودی برای تمام ردیف‌ها (هنگام تغییر انبار)
                updateAllStockInfo() {
                    this.invoiceItems.forEach((item, index) => {
                        this.updateStockInfo(index);
                    });
                },

                // فرمت نمایش عدد
                formatCurrency(value) {
                    if (isNaN(value)) return 0;
                    return Number(value).toLocaleString('en-US');
                }
            }
        }
    </script>
</x-app-layout>