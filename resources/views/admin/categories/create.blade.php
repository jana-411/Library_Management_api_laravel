@extends('admin.layouts.app')

@section('title', 'إضافة تصنيف')

@section('content')

    <a href="{{ route('admin.categories.index') }}"
       class="text-sm font-semibold text-[#155B47] hover:underline">
        العودة إلى التصنيفات
    </a>

    <div class="mx-auto mt-6 max-w-2xl rounded-2xl bg-white p-8 shadow-sm">

        <h2 class="mb-6 text-2xl font-bold text-[#183B32]">
            إضافة تصنيف جديد
        </h2>

        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <div>
                <label for="name"
                       class="mb-2 block font-semibold text-[#183B32]">
                    اسم التصنيف
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    placeholder="أدخل اسم التصنيف"
                    class="w-full rounded-xl border border-gray-200 px-4 py-3 outline-none transition focus:border-[#155B47]"
                >

                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-8 flex gap-3">

                <button type="submit"
                        class="rounded-xl bg-[#155B47] px-6 py-3 font-semibold text-white transition hover:bg-[#183B32]">
                    إضافة التصنيف
                </button>

                <a href="{{ route('admin.categories.index') }}"
                   class="rounded-xl border border-gray-200 px-6 py-3 font-semibold text-[#183B32] transition hover:bg-gray-50">
                    إلغاء
                </a>

            </div>

        </form>

    </div>

@endsection
