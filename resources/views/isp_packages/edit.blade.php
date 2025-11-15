<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('ویرایش بسته اینترنت') }}: {{ $package->name }}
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

                    <form action="{{ route('isp-packages.update', $package->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block font-medium text-sm text-gray-700">نام بسته (اجباری)</label>
                                <input id="name" name="name" type="text" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('name', $package->name) }}" required>
                            </div>

                            <div>
                                <label for="price" class="block font-medium text-sm text-gray-700">قیمت فروش (اجباری)</label>
                                <input id="price" name="price" type="number" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('price', $package->price) }}" required>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="description" class="block font-medium text-sm text-gray-700">توضیحات (اختیاری)</label>
                            <textarea id="description" name="description" rows="3" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">{{ old('description', $package->description) }}</textarea>
                        </div>

                        <hr class="my-6">

                        <h3 class="text-lg font-medium text-gray-900 mb-4">مشخصات فنی بسته</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            <div>
                                <label for="download_speed_mb" class="block font-medium text-sm text-gray-700">سرعت دانلود (Mb)</label>
                                <input id="download_speed_mb" name="download_speed_mb" type="number" value="{{ old('download_speed_mb', $package->download_speed_mb) }}" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                            </div>
                            <div>
                                <label for="upload_speed_mb" class="block font-medium text-sm text-gray-700">سرعت آپلود (Mb)</label>
                                <input id="upload_speed_mb" name="upload_speed_mb" type="number" value="{{ old('upload_speed_mb', $package->upload_speed_mb) }}" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                            </div>
                            <div>
                                <label for="data_limit_gb" class="block font-medium text-sm text-gray-700">حجم بسته (GB) (0=نامحدود)</label>
                                <input id="data_limit_gb" name="data_limit_gb" type="number" value="{{ old('data_limit_gb', $package->data_limit_gb) }}" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                            </div>
                            <div>
                                <label for="duration_days" class="block font-medium text-sm text-gray-700">مدت زمان (روز)</label>
                                <input id="duration_days" name="duration_days" type="number" value="{{ old('duration_days', $package->duration_days) }}" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                بروزرسانی بسته
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>