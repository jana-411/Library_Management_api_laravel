@extends('admin.layouts.app')

@section('title', 'إضافة كتاب')

@section('content')
    <form method="POST"
      action="{{ route('admin.books.store') }}"
      enctype="multipart/form-data"
      class="max-w-3xl space-y-6 rounded-2xl bg-white p-8 shadow-sm">
        @csrf

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="name" class="mb-1.5 block text-sm font-semibold">الاسم</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="255" class="w-full rounded-xl border border-[#183B32]/15 px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]">
                @error('name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div>
    <label for="auther_id" class="mb-1.5 block text-sm font-semibold">
        المؤلف
    </label>

    <select
        id="auther_id"
        name="auther_id"
        required
        class="w-full rounded-xl border border-[#183B32]/15 bg-white px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]"
    >
        <option value="">اختر المؤلف</option>

        @foreach ($authors as $author)
            <option value="{{ $author->id }}"
                @selected(old('auther_id') == $author->id)>
                {{ $author->name }}
            </option>
        @endforeach
    </select>

    @error('auther_id')
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
            <div>
                <label for="price" class="mb-1.5 block text-sm font-semibold">السعر</label>
                <input id="price" type="number" name="price" value="{{ old('price') }}" required min="0" step="1" class="w-full rounded-xl border border-[#183B32]/15 px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]">
                @error('price') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="quantity" class="mb-1.5 block text-sm font-semibold">الكمية</label>
                <input id="quantity" type="number" name="quantity" value="{{ old('quantity') }}" required min="0" step="1" class="w-full rounded-xl border border-[#183B32]/15 px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]">
                @error('quantity') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="description" class="mb-1.5 block text-sm font-semibold">الوصف (اختياري)</label>
            <textarea id="description" name="description" rows="4" maxlength="255" class="w-full rounded-xl border border-[#183B32]/15 px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]">{{ old('description') }}</textarea>
            @error('description') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>

       <div>
    <label for="image">صورة الكتاب</label>
    <input
        type="file"
        name="image"
        id="image"
        accept="image/*"
    >
</div>

        <fieldset>
            <legend class="mb-2 text-sm font-semibold">التصنيفات (اختر تصنيفًا واحدًا على الأقل)</legend>
            <div class="grid gap-2 sm:grid-cols-3">
                @forelse ($categories as $category)
                    <label class="flex cursor-pointer items-center gap-2 rounded-xl bg-[#E3F5EF] px-4 py-2.5 transition hover:bg-[#BCE9E0]">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}" class="h-4 w-4 accent-[#155B47]" @checked(in_array($category->id, (array) old('categories', [])))>
                        <span>{{ $category->name ?? 'التصنيف رقم '.$category->id }}</span>
                    </label>
                @empty
                    <p class="text-[#8A9690]">لا توجد تصنيفات في قاعدة البيانات، لذا لا يمكن إضافة كتاب حاليًا.</p>
                @endforelse
            </div>
            @error('categories') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            @error('categories.*') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </fieldset>

        <div class="flex items-center gap-4">
            <button type="submit" class="cursor-pointer rounded-xl bg-[#155B47] px-6 py-2.5 font-semibold text-white transition hover:bg-[#183B32]">إضافة كتاب</button>
            <a href="{{ route('admin.books.index') }}" class="text-sm underline">إلغاء</a>
        </div>
    </form>
@endsection
