@extends('admin.layouts.app')

@section('title', 'تعديل الكتاب')

@section('content')

    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('admin.books.index') }}"
               class="text-sm font-semibold text-[#155B47] hover:underline">
                العودة إلى الكتب
            </a>

           <a href="{{ route('admin.books.edit', $book->id) }}"
   class="inline-block rounded-xl bg-[#155B47] px-6 py-2.5 font-semibold text-white transition hover:bg-[#183B32]">
    تعديل الكتاب
</a>

            <p class="mt-1 text-sm text-[#8A9690]">
                حدّث معلومات الكتاب وتصنيفاته.
            </p>
        </div>
    </div>

    <form method="POST"
      enctype="multipart/form-data"
      action="{{ route('admin.books.update', $book->id) }}"
      class="max-w-4xl space-y-6 rounded-2xl bg-white p-8 shadow-sm">

        @csrf
        @method('PUT')

        {{-- Book Information --}}
        <div>
            <h3 class="mb-5 border-b border-[#183B32]/10 pb-3 font-semibold text-[#155B47]">
                معلومات الكتاب
            </h3>

            <div class="grid gap-6 sm:grid-cols-2">

                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold">
                        اسم الكتاب
                    </label>

                    <input id="name"
                           type="text"
                           dir="auto"
                           name="name"
                           value="{{ old('name', $book->name) }}"
                           required
                           maxlength="255"
                           class="w-full rounded-xl border border-[#183B32]/15 px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]">

                    @error('name')
                        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="author" class="mb-1.5 block text-sm font-semibold">
                        المؤلف
                    </label>

                    <input id="author"
                           type="text"
                           dir="auto"
                           name="author"
                           value="{{ old('author', $book->author) }}"
                           required
                           maxlength="255"
                           class="w-full rounded-xl border border-[#183B32]/15 px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]">

                    @error('author')
                        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="price" class="mb-1.5 block text-sm font-semibold">
                        السعر
                    </label>

                    <input id="price"
                           type="number"
                           name="price"
                           value="{{ old('price', $book->price) }}"
                           required
                           min="0"
                           step="1"
                           class="w-full rounded-xl border border-[#183B32]/15 px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]">

                    @error('price')
                        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="quantity" class="mb-1.5 block text-sm font-semibold">
                        الكمية المتوفرة
                    </label>

                    <input id="quantity"
                           type="number"
                           name="quantity"
                           value="{{ old('quantity', $book->quantity) }}"
                           required
                           min="0"
                           step="1"
                           class="w-full rounded-xl border border-[#183B32]/15 px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]">

                    @error('quantity')
                        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Description --}}
        <div>
            <label for="description" class="mb-1.5 block text-sm font-semibold">
                الوصف (اختياري)
            </label>

            <textarea id="description"
                      name="description"
                      rows="4"
                      maxlength="255"
                      class="w-full rounded-xl border border-[#183B32]/15 px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]">{{ old('description', $book->description) }}</textarea>

            @error('description')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
    <label for="image" class="mb-2 block font-semibold">
        صورة غلاف الكتاب
    </label>

    <div class="mb-3">
        <img
            src="{{ $book->image
                ? (\Illuminate\Support\Str::startsWith($book->image, ['http://', 'https://'])
                    ? $book->image
                    : \Illuminate\Support\Facades\Storage::url($book->image))
                : asset('images/book-placeholder.svg') }}"
            alt="غلاف الكتاب"
            class="h-48 w-36 rounded-xl border object-cover"
        >
    </div>

    <input
        id="image"
        type="file"
        name="image"
        accept="image/*"
        class="w-full rounded-xl border border-[#183B32]/15 bg-white px-4 py-3"
    >

    @error('image')
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>

        {{-- Categories --}}
        <fieldset>
            <legend class="mb-2 font-semibold text-[#155B47]">
                تصنيفات الكتاب
            </legend>

            <p class="mb-4 text-sm text-[#8A9690]">
                حدّد التصنيفات المرتبطة بهذا الكتاب.
                ألغِ تحديد التصنيف لإزالته.
            </p>

            @php
                $selectedCategories = old(
                    'categories',
                    $book->categories->pluck('id')->toArray()
                );
            @endphp

            <input type="hidden" name="categories_present" value="1">

            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">

                @forelse ($categories as $category)

                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-[#183B32]/10 bg-[#E3F5EF] px-4 py-3 transition hover:bg-[#BCE9E0]">

                        <input type="checkbox"
                               name="categories[]"
                               value="{{ $category->id }}"
                               @checked(in_array($category->id, (array) $selectedCategories))
                               class="h-4 w-4 accent-[#155B47]">

                        <span class="text-sm font-medium text-[#183B32]">
                            {{ $category->name ?? 'التصنيف رقم '.$category->id }}
                        </span>

                    </label>

                @empty

                    <p class="text-sm text-[#8A9690]">
                        لا توجد تصنيفات متاحة.
                    </p>

                @endforelse

            </div>

            @error('categories')
                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
            @enderror

            @error('categories.*')
                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
            @enderror

        </fieldset>

        {{-- Buttons --}}
        <div class="flex flex-wrap items-center gap-4 border-t border-[#183B32]/10 pt-6">

            <button type="submit"
                    class="cursor-pointer rounded-xl bg-[#155B47] px-7 py-3 font-semibold text-white transition hover:bg-[#183B32]">
                حفظ التغييرات
            </button>

          <a href="{{ route('admin.books.show', $book->id) }}"
   class="rounded-xl border border-[#183B32]/20 px-7 py-3 text-sm font-semibold text-[#155B47] transition hover:bg-[#E3F5EF]">
    إلغاء
</a>

        </div>

    </form>

@endsection
