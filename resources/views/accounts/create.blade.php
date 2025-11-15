<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('ایجاد حساب/صندوق جدید') }}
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

                    <form action="{{ route('accounts.store') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block font-medium text-sm text-gray-700">نام حساب (مثال: صندوق اصلی) (اجباری)</label>
                                <input id="name" name="name" type="text" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('name') }}" required>
                            </div>

                            <div>
                                <label for="type" class="block font-medium text-sm text-gray-700">نوع حساب (اجباری)</label>
                                <select id="type" name="type" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                                    <option value="cash" {{ old('type') == 'cash' ? 'selected' : '' }}>صندوق نقد (Cash)</option>
                                    <option value="bank" {{ old('type') == 'bank' ? 'selected' : '' }}>حساب بانکی (Bank)</option>
                                </select>
                            </div>

                            <div>
                                <label for="current_balance" class="block font-medium text-sm text-gray-700">موجودی اولیه (اجباری)</label>
                                <input id="current_balance" name="current_balance" type="number" step="any" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ old('current_balance', 0) }}" required>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="description" class="block font-medium text-sm text-gray-700">توضیحات (مثال: شماره حساب بانکی) (اختیاری)</label>
                            <textarea id="description" name="description" rows="3" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">{{ old('description') }}</textarea>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                ذخیره حساب
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>