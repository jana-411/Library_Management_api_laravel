@extends('admin.layouts.app')

@section('title', 'Books')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.books.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="search" name="search" value="{{ $search }}" placeholder="Search by name or author" aria-label="Search books" class="w-72 max-w-full rounded-xl border border-[#183B32]/15 bg-white px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]">
            <button type="submit" class="cursor-pointer rounded-xl bg-[#E3F5EF] px-5 py-2.5 font-semibold text-[#155B47] transition hover:bg-[#BCE9E0]">Search</button>
            @if ($search !== '')
                <a href="{{ route('admin.books.index') }}" class="px-2 text-sm underline">Clear</a>
            @endif
        </form>
        <a href="{{ route('admin.books.create') }}" class="rounded-xl bg-[#155B47] px-5 py-2.5 font-semibold text-white transition hover:bg-[#183B32]">Add Book</a>
    </div>

    @if (session('success'))
    <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-5 py-3 text-green-800">
        {{ session('success') }}
    </div>
    @endif

    <div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#E3F5EF]">
                <tr>
                    <th class="px-5 py-3">ID</th>
                    <th class="px-5 py-3">Name</th>
                    <th class="px-5 py-3">Author</th>
                    <th class="px-5 py-3">Price</th>
                    <th class="px-5 py-3">Available</th>
                    <th class="px-5 py-3"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#183B32]/10">
                @forelse ($books as $book)
                    <tr class="transition hover:bg-[#F8F2E8]/60">
                        <td class="px-5 py-4 text-[#8A9690]">{{ $book->id }}</td>
                        <td class="px-5 py-4 font-semibold">{{ $book->name }}</td>
                        <td class="px-5 py-4">{{ $book->author }}</td>
                        <td class="px-5 py-4">{{ $book->price }}</td>
                        <td class="px-5 py-4 {{ $book->quantity > 0 ? '' : 'font-semibold text-red-700' }}">{{ $book->quantity }}</td>
                       <td class="px-5 py-4 text-right">
    <div class="flex items-center justify-end gap-4">

        <a href="{{ route('admin.books.show', $book->id) }}"
            class="font-semibold text-[#155B47] hover:underline">
            View Details
        </a>

        <form action="{{ route('admin.books.destroy', $book->id) }}"
            method="POST"
            onsubmit="return confirm('Are you sure you want to delete this book?');">

            @csrf
            @method('DELETE')

            <button type="submit"
                title="Delete Book"
                class="cursor-pointer rounded-lg p-2 text-red-600 transition hover:bg-red-50 hover:text-red-800">

                <svg xmlns="http://www.w3.org/2000/svg"
                    width="20" height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <path d="M3 6h18"/>
                    <path d="M8 6V4h8v2"/>
                    <path d="M19 6l-1 14H6L5 6"/>
                    <path d="M10 11v6"/>
                    <path d="M14 11v6"/>

                </svg>
            </button>
        </form>

    </div>
</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-[#8A9690]">{{ $search !== '' ? 'No books match your search.' : 'No books yet. Use Add Book to create one.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
