<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('ثبت موجودی اولیه') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <form action="{{ route('opening.inventory.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="inventory_site_id" class="block font-medium text-sm text-gray-700">انتخاب انبار</label>
                            <select id="inventory_site_id" name="inventory_site_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                                <option value="">یک انبار را انتخاب کنید...</option>
                                @foreach ($sites as $site)
                                    <option value="{{ $site->id }}">{{ $site->name }}</option>
                                @endforeach
                            </select>
                            @error('inventory_site_id')
                                <span class="text-sm text-red-600">{{ $message }}</span>
                            @enderror
                        </div>

                        <hr class="my-6">

                        <h3 class="text-lg font-medium text-gray-900 mb-4">لیست کالاها</h3>
                        <div class="space-y-4">
                            @foreach ($items as $item)
                                <div class="grid grid-cols-3 gap-4 items-center">
                                    <div class="col-span-2">
                                        <label for="quantities[{{ $item->id }}]" class="block font-medium text-sm text-gray-900">{{ $item->name }}</label>
                                        <span class="text-xs text-gray-500">{{ $item->unit?->name }}</span>
                                    </div>
                                    <div>
                                        <input id="quantities[{{ $item->id }}]" 
                                               name="quantities[{{ $item->id }}]" 
                                               type="number" 
                                               step="any"
                                               placeholder="0"
                                               class="block w-full rounded-md shadow-sm border-gray-300">
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                ثبت موجودی
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>