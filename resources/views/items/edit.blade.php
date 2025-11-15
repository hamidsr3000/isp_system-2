<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('ویرایش کالا') }}: {{ $item->name }}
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

                    <form action="{{ route('items.update', $item->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block font-medium text-sm text-gray-700">نام کالا (اجباری)</label>
                                <input id="name" name="name" type="text" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('name', $item->name) }}" required>
                            </div>
                            
                            <div>
                                <label for="sale_price" class="block font-medium text-sm text-gray-700">قیمت فروش</label>
                                <input id="sale_price" name="sale_price" type="number" value="{{ old('sale_price', $item->sale_price) }}" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                            </div>
                            
                            <div>
                                <label for="purchase_price" class="block font-medium text-sm text-gray-700">قیمت خرید</label>
                                <input id="purchase_price" name="purchase_price" type="number" value="{{ old('purchase_price', $item->purchase_price) }}" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                            </div>

                            <div>
                                <label for="inventory_category_id" class="block font-medium text-sm text-gray-700">دسته‌بندی</label>
                                <select id="inventory_category_id" name="inventory_category_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                                    <option value="">انتخاب کنید...</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('inventory_category_id', $item->inventory_category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label for="inventory_brand_id" class="block font-medium text-sm text-gray-700">برند</label>
                                <select id="inventory_brand_id" name="inventory_brand_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                                    <option value="">انتخاب کنید...</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ old('inventory_brand_id', $item->inventory_brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label for="inventory_site_id" class="block font-medium text-sm text-gray-700">انبار پیش‌فرض</label>
                                <select id="inventory_site_id" name="inventory_site_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                                    <option value="">انتخاب کنید...</option>
                                    @foreach ($sites as $site)
                                        <option value="{{ $site->id }}" {{ old('inventory_site_id', $item->inventory_site_id) == $site->id ? 'selected' : '' }}>{{ $site->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label for="measure_unit_id" class="block font-medium text-sm text-gray-700">واحد اندازه‌گیری</label>
                                <select id="measure_unit_id" name="measure_unit_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                                    <option value="">انتخاب کنید...</option>
                                    @foreach ($units as $unit)
                                        <option value="{{ $unit->id }}" {{ old('measure_unit_id', $item->measure_unit_id) == $unit->id ? 'selected' : '' }}>{{ $unit->name }} ({{ $unit->short_name }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                بروزرسانی کالا
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>