<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add New Subscription') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <x-input-error :messages="$errors->all()" class="mb-4" />

                    <form action="{{ route('isp_subscriptions.store') }}" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <div>
                                <x-input-label for="customer_id" :value="__('Customer')" />
                                <select name="customer_id" id="customer_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }} ({{ $customer->isp_username }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <x-input-label for="isp_package_id" :value="__('ISP Package')" />
                                <select name="isp_package_id" id="isp_package_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    @foreach($packages as $package)
                                        <option value="{{ $package->id }}" data-price="{{ $package->price }}" {{ old('isp_package_id') == $package->id ? 'selected' : '' }}>
                                            {{ $package->name }} ({{ $package->price }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <x-input-label for="start_date" :value="__('Start Date')" />
                                <x-text-input id="start_date" class="block mt-1 w-full" type="date" name="start_date" :value="old('start_date', now()->format('Y-m-d'))" required />
                            </div>

                            <div>
                                <x-input-label for="end_date" :value="__('End Date')" />
                                <x-text-input id="end_date" class="block mt-1 w-full" type="date" name="end_date" :value="old('end_date')" required />
                            </div>

                            <div>
                                <x-input-label for="base_price" :value="__('Base Price')" />
                                <x-text-input id="base_price" class="block mt-1 w-full bg-gray-100" type="number" name="base_price" :value="old('base_price')" required readonly step="0.01" />
                            </div>

                            <div>
                                <x-input-label for="price" :value="__('Final Price (Editable)')" />
                                <x-text-input id="price" class="block mt-1 w-full" type="number" name="price" :value="old('price')" required step="0.01" />
                            </div>
                            
                            <div>
                                <x-input-label for="discount" :value="__('Discount')" />
                                <x-text-input id="discount" class="block mt-1 w-full" type="number" name="discount" :value="old('discount', 0)" step="0.01" />
                            </div>

                            <div>
                                <x-input-label for="paid_amount" :value="__('Paid Amount')" />
                                <x-text-input id="paid_amount" class="block mt-1 w-full" type="number" name="paid_amount" :value="old('paid_amount', 0)" required step="0.01" />
                            </div>
                            
                            <div>
                                <x-input-label for="free_data" :value="__('Free Data (GB)')" />
                                <x-text-input id="free_data" class="block mt-1 w-full" type="number" name="free_data" :value="old('free_data', 0)" step="0.01" />
                            </div>

                            <div>
                                <x-input-label for="status" :value="__('Status')" />
                                <select name="status" id="status" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="active" selected>{{ __('Active') }}</option>
                                    <option value="expired">{{ __('Expired') }}</option>
                                    <option value="cancelled">{{ __('Cancelled') }}</option>
                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <x-input-label for="notes" :value="__('Notes')" />
                                <textarea id="notes" name="notes" rows="3" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('notes') }}</textarea>
                            </div>

                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Create Subscription') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const packageSelect = document.getElementById('isp_package_id');
            const basePriceInput = document.getElementById('base_price');
            const priceInput = document.getElementById('price');

            function updatePrices() {
                const selectedOption = packageSelect.options[packageSelect.selectedIndex];
                const price = selectedOption.getAttribute('data-price') || 0;
                
                basePriceInput.value = price;
                // اگر قیمت نهایی خالی بود، آن را با قیمت پایه پر کن
                if (priceInput.value === '' || priceInput.value == 0) {
                    priceInput.value = price;
                }
            }

            packageSelect.addEventListener('change', updatePrices);
            
            // اجرای اولیه در زمان بارگذاری صفحه
            updatePrices();
        });
    </SCriPt>
    @endpush
    
</x-app-layout>