@extends('admin.layouts.app')

@section('title', 'Book Details')

@section('content')
    <a href="{{ route('admin.books.index') }}" class="text-sm font-semibold text-[#155B47] hover:underline">Back to books</a>
   <a href="{{ route('admin.books.edit', $book->id) }}"
   class="inline-block rounded-xl bg-[#155B47] px-6 py-2.5 font-semibold text-white transition hover:bg-[#183B32]">
    Edit Book
</a>

    <div class="mt-4 grid gap-6 lg:grid-cols-3">
        <section class="rounded-2xl border-l-8 border-[#155B47] bg-white p-8 shadow-sm lg:col-span-2">
            <h2 class="font-serif text-3xl font-bold">{{ $book->name }}</h2>
            <p class="mt-1 text-[#8A9690]">by {{ $book->author }}</p>

            <h3 class="mt-8 font-semibold">Description</h3>
            <p class="mt-2 max-w-prose whitespace-pre-line leading-relaxed">{{ $book->description ?: 'No description.' }}</p>

            <h3 class="mt-8 font-semibold">Categories</h3>
            <div class="mt-2 flex flex-wrap gap-2">
                @forelse ($book->categories as $category)
                    <span class="rounded-full bg-[#E3F5EF] px-4 py-1 text-sm font-medium text-[#155B47]">{{ $category->name ?? 'Category #'.$category->id }}</span>
                @empty
                    <span class="text-[#8A9690]">No categories.</span>
                @endforelse
            </div>
        </section>

        <aside class="h-fit rounded-2xl bg-white p-8 shadow-sm">
            <dl class="space-y-6">
                <div>
                    <dt class="text-sm text-[#8A9690]">Price</dt>
                    <dd class="font-serif text-3xl font-bold">{{ $book->price }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-[#8A9690]">Available quantity</dt>
                    <dd class="font-serif text-3xl font-bold">{{ $book->quantity }}</dd>
                </div>
            </dl>
        </aside>
    </div>
@endsection
