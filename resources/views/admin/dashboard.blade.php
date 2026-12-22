@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h2 class="font-serif text-2xl font-bold">Welcome to Library Management Dashboard</h2>

    <div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border-l-8 border-[#155B47] bg-white p-6 shadow-sm">
            <p class="text-sm text-[#8A9690]">Total Books</p>
            <p class="mt-2 font-serif text-4xl font-bold">{{ $totalBooks }}</p>
        </div>
        <div class="rounded-2xl border-l-8 border-[#BCE9E0] bg-white p-6 shadow-sm">
            <p class="text-sm text-[#8A9690]">Total Users</p>
            <p class="mt-2 font-serif text-4xl font-bold">{{ $totalUsers }}</p>
        </div>
        <div class="rounded-2xl border-l-8 border-[#183B32] bg-white p-6 shadow-sm">
            <p class="text-sm text-[#8A9690]">Total Borrow Requests</p>
            <p class="mt-2 font-serif text-4xl font-bold">{{ $totalBorrows }}</p>
        </div>
        <div class="rounded-2xl border-l-8 border-amber-300 bg-white p-6 shadow-sm">
            <p class="text-sm text-[#8A9690]">Pending Borrow Requests</p>
            <p class="mt-2 font-serif text-4xl font-bold">{{ $pendingBorrows }}</p>
        </div>
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <a href="{{ route('admin.books.create') }}" class="rounded-xl bg-[#155B47] px-5 py-2.5 font-semibold text-white transition hover:bg-[#183B32]">Add Book</a>
        <a href="{{ route('admin.borrows.index') }}" class="rounded-xl bg-[#E3F5EF] px-5 py-2.5 font-semibold text-[#155B47] transition hover:bg-[#BCE9E0]">View borrow requests</a>
    </div>
@endsection
