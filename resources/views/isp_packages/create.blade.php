<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create ISP Package') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <x-input-error :messages="$errors->all()" class="mb-4" />

                    <form action="{{ route('isp_packages.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="name" :value="__('Package Name')" />
                                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
                            </div>
                            
                            <div>
                                <x-input-label for="price" :value="__('Price')" />
                                <x-text-input id="price" class="block mt-1 w-full" type="number" name="price" :value="old('price')" required step="0.01" />
                            </div>

                            <div>
                                <x-input-label for="speed" :value="__('Speed (e.g., 5 Mbps)')" />
                                <x-text-input id="speed" class="block mt-1 w-full" type="text" name="speed" :value="old('speed')" />
                            </div>

                            <div>
                                <x-input-label for="data_limit_mb" :value="__('Data Limit (MB)')" />
                                <x-text-input id="data_limit_mb" class="block mt-1 w-full" type="number" name="data_limit_mb" :value="old('data_limit_mb')" />
                            </div>

                            <div>
                                <x-input-label for="duration_days" :value="__('Duration (Days)')" />
                                <x-text-input id="duration_days" class="block mt-1 w-full" type="number" name="duration_days" :value="old('duration_days')" required />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Create Package') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>