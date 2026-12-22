@extends('admin.layouts.app')

@section('title', 'Add Book')

@section('content')
    <form method="POST" action="{{ route('admin.books.store') }}" class="max-w-3xl space-y-6 rounded-2xl bg-white p-8 shadow-sm">
        @csrf

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="name" class="mb-1.5 block text-sm font-semibold">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="255" class="w-full rounded-xl border border-[#183B32]/15 px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]">
                @error('name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="author" class="mb-1.5 block text-sm font-semibold">Author</label>
                <input id="author" type="text" name="author" value="{{ old('author') }}" required maxlength="255" class="w-full rounded-xl border border-[#183B32]/15 px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]">
                @error('author') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="price" class="mb-1.5 block text-sm font-semibold">Price</label>
                <input id="price" type="number" name="price" value="{{ old('price') }}" required min="0" step="1" class="w-full rounded-xl border border-[#183B32]/15 px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]">
                @error('price') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="quantity" class="mb-1.5 block text-sm font-semibold">Quantity</label>
                <input id="quantity" type="number" name="quantity" value="{{ old('quantity') }}" required min="0" step="1" class="w-full rounded-xl border border-[#183B32]/15 px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]">
                @error('quantity') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="description" class="mb-1.5 block text-sm font-semibold">Description (optional)</label>
            <textarea id="description" name="description" rows="4" maxlength="255" class="w-full rounded-xl border border-[#183B32]/15 px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]">{{ old('description') }}</textarea>
            @error('description') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <fieldset>
            <legend class="mb-2 text-sm font-semibold">Categories (choose at least one)</legend>
            <div class="grid gap-2 sm:grid-cols-3">
                @forelse ($categories as $category)
                    <label class="flex cursor-pointer items-center gap-2 rounded-xl bg-[#E3F5EF] px-4 py-2.5 transition hover:bg-[#BCE9E0]">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}" class="h-4 w-4 accent-[#155B47]" @checked(in_array($category->id, (array) old('categories', [])))>
                        <span>{{ $category->name ?? 'Category #'.$category->id }}</span>
                    </label>
                @empty
                    <p class="text-[#8A9690]">No categories exist in the database, so a book cannot be added yet.</p>
                @endforelse
            </div>
            @error('categories') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            @error('categories.*') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </fieldset>

        <div class="flex items-center gap-4">
            <button type="submit" class="cursor-pointer rounded-xl bg-[#155B47] px-6 py-2.5 font-semibold text-white transition hover:bg-[#183B32]">Add Book</button>
            <a href="{{ route('admin.books.index') }}" class="text-sm underline">Cancel</a>
        </div>
    </form>
@endsection
