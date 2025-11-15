<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('ویرایش تامین‌کننده') }}: {{ $vendor->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <form action="{{ route('vendors.update', $vendor->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block font-medium text-sm text-gray-700">نام تامین‌کننده</label>
                                <input id="name" name="name" type="text" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('name', $vendor->name) }}" required>
                                @error('name')
                                    <span class="text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="contact_person" class="block font-medium text-sm text-gray-700">شخص تماس (اختیاری)</label>
                                <input id="contact_person" name="contact_person" type="text" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('contact_person', $vendor->contact_person) }}">
                            </div>

                            <div>
                                <label for="phone" class="block font-medium text-sm text-gray-700">تلفن (اختیاری)</label>
                                <input id="phone" name="phone" type="text" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('phone', $vendor->phone) }}">
                            </div>

                            <div>
                                <label for="email" class="block font-medium text-sm text-gray-700">ایمیل (اختیاری)</label>
                                <input id="email" name="email" type="email" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('email', $vendor->email) }}">
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="address" class="block font-medium text-sm text-gray-700">آدرس (اختیاری)</label>
                            <textarea id="address" name="address" rows="3" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">{{ old('address', $vendor->address) }}</textarea>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                بروزرسانی
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>