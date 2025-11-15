    <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('ثبت فاکتور خرید جدید') }}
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

                    <form action="{{ route('purchases.store') }}" method="POST" x-data="purchaseForm()">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div>
                                <label for="purchase_date" class="block font-medium text-sm text-gray-700">تاریخ فاکتور (اجباری)</label>
                                <input id="purchase_date" name="purchase_date" type="date" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('purchase_date', date('Y-m-d')) }}" required>
                            </div>
                            <div>
                                <label for="vendor_id" class="block font-medium text-sm text-gray-700">تامین‌کننده (اجباری)</label>
                                <select id="vendor_id" name="vendor_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                                    <option value="">انتخاب کنید...</option>
                                    @foreach ($vendors as $vendor)
                                        <option value="{{ $vendor->id }}" {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="inventory_site_id" class="block font-medium text-sm text-gray-700">انبار مقصد (اجباری)</label>
                                <select id="inventory_site_id" name="inventory_site_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                                    <option value="">انتخاب کنید...</option>
                                    @foreach ($sites as $site)
                                        <option value="{{ $site->id }}" {{ old('inventory_site_id') == $site->id ? 'selected' : '' }}>{{ $site->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="purchase_number" class="block font-medium text-sm text-gray-700">شماره فاکتور (اختیاری)</label>
                                <input id="purchase_number" name="purchase_number" type="text" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('purchase_number') }}">
                            </div>
                            <div class="col-span-1 md:col-span-2">
                                <label for="notes" class="block font-medium text-sm text-gray-700">یادداشت (اختیاری)</label>
                                <input id="notes" name="notes" type="text" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('notes') }}">
                            </div>
                        </div>

                        <hr class="my-6">

                        <h3 class="text-lg font-medium text-gray-900 mb-4">ردیف‌های فاکتور</h3>

                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">کالا (اجباری)</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">تعداد (اجباری)</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">قیمت واحد (اجباری)</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">مجموع</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500"></th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <template x-for="(item, index) in invoiceItems" :key="index">
                                    <tr>
                                        <td class="px-2 py-2">
                                            <select :name="'items[' + index + '][item_id]'" class="block w-full rounded-md shadow-sm border-gray-300" required>
                                                <option value="">انتخاب کنید...</option>
                                                @foreach ($items as $item)
                                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                @endforeach
                                            </select>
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
                                            <input type="text" x-model="item.total" class="block w-full rounded-md bg-gray-100 border-gray-300" readonly>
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

                        <div class="mt-4">
                            <button type="button" @click="addItem()" class="inline-flex items-center px-4 py-2 bg-green-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-400">
                                + افزودن ردیف
                            </button>
                        </div>

                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <div class="flex justify-end">
                                <span class="text-lg font-medium text-gray-900">مجموع کل فاکتور:</span>
                                <span class="text-lg font-medium text-gray-900 ml-4" x-text="formatCurrency(grandTotal)">0</span>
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
        function purchaseForm() {
            return {
                invoiceItems: [
                    { item_id: '', quantity: 1, unit_price: 0, total: 0 }
                ],
                grandTotal: 0,

                // افزودن ردیف جدید
                addItem() {
                    this.invoiceItems.push({ item_id: '', quantity: 1, unit_price: 0, total: 0 });
                },

                // حذف یک ردیف
                removeItem(index) {
                    // حداقل یک ردیف باید باقی بماند
                    if (this.invoiceItems.length > 1) {
                        this.invoiceItems.splice(index, 1);
                    }
                    this.calculateGrandTotal();
                },

                // محاسبه مجموع هر ردیف
                calculateTotal(index) {
                    let item = this.invoiceItems[index];
                    item.total = parseFloat(item.quantity) * parseFloat(item.unit_price);
                    this.calculateGrandTotal();
                },

                // محاسبه مجموع کل فاکتور
                calculateGrandTotal() {
                    this.grandTotal = this.invoiceItems.reduce((total, item) => {
                        return total + (parseFloat(item.quantity) * parseFloat(item.unit_price));
                    }, 0);
                },

                // برای نمایش زیبا و جداکننده هزارگان
                formatCurrency(value) {
                    if (isNaN(value)) return 0;
                    return Number(value).toLocaleString('en-US');
                }
            }
        }
    </script>
</x-app-layout>