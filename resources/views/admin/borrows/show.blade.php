@extends('admin.layouts.app')

@section('title', 'Borrow #'.$borrow->id)

@section('content')
    <a href="{{ route('admin.borrows.index') }}" class="text-sm font-semibold text-[#155B47] hover:underline">Back to borrow requests</a>

    <div class="mt-4 grid gap-6 lg:grid-cols-2">
        <section class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="font-serif text-xl font-bold">User</h2>
            <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                <dt class="text-[#8A9690]">Name</dt><dd class="font-semibold">{{ $borrow->user?->name ?? '—' }}</dd>
                <dt class="text-[#8A9690]">Phone number</dt><dd class="font-semibold">{{ $borrow->user?->phone ?? '—' }}</dd>
            </dl>
        </section>

        <section class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="font-serif text-xl font-bold">Borrow request</h2>
            <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                <dt class="text-[#8A9690]">Borrow ID</dt><dd class="font-semibold">{{ $borrow->id }}</dd>
                <dt class="text-[#8A9690]">Address</dt><dd class="font-semibold">{{ $borrow->address }}</dd>
                <dt class="text-[#8A9690]">Created</dt><dd class="font-semibold">{{ $borrow->created_at?->format('Y-m-d H:i') }}</dd>
                <dt class="text-[#8A9690]">Borrow status</dt><dd class="font-semibold">{{ $borrow->status ?? '—' }}</dd>
                <dt class="text-[#8A9690]">Payment status</dt><dd class="font-semibold">{{ $borrow->pay ?? '—' }}</dd>
            </dl>
        </section>
    </div>

    <section class="mt-6 overflow-x-auto rounded-2xl bg-white shadow-sm">
        <h2 class="p-6 pb-4 font-serif text-xl font-bold">Borrowed books</h2>
        <table class="w-full text-left text-sm">
            <thead class="bg-[#E3F5EF]">
                <tr>
                    <th class="px-6 py-3">Name</th>
                    <th class="px-6 py-3">Author</th>
                    <th class="px-6 py-3">Price</th>
                    <th class="px-6 py-3">Return date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#183B32]/10">
                @forelse ($borrow->books as $book)
                    <tr>
                        <td class="px-6 py-4 font-semibold">{{ $book->name }}</td>
                        <td class="px-6 py-4">{{ $book->author }}</td>
                        <td class="px-6 py-4">{{ $book->price ?? '—' }}</td>
                        <td class="px-6 py-4">{{ $book->pivot->return_date ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-8 text-center text-[#8A9690]">This request has no books.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    {{-- Two separate forms, so each value can be saved on its own --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <form method="POST" action="{{ route('admin.borrows.update', $borrow->id) }}" class="rounded-2xl bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            <label for="status" class="mb-1.5 block font-semibold">Borrow status</label>
            <div class="flex flex-wrap gap-3">
                <select id="status" name="status" required class="flex-1 rounded-xl border border-[#183B32]/15 bg-white px-4 py-2.5">
                    @foreach (['preparing', 'sending', 'recieved'] as $status)
                        <option value="{{ $status }}" @selected($borrow->status === $status) @disabled(! in_array($status, $allowedStatuses))>{{ $status }}</option>
                    @endforeach
                </select>
                <button type="submit" class="cursor-pointer rounded-xl bg-[#155B47] px-5 py-2.5 font-semibold text-white transition hover:bg-[#183B32]">Save status</button>
            </div>
            <p class="mt-2 text-sm text-[#8A9690]">Status moves forward one step at a time. Changing to sending takes the books out of stock.</p>
            @error('status') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </form>

        <form method="POST" action="{{ route('admin.borrows.update', $borrow->id) }}" class="rounded-2xl bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            <label for="pay" class="mb-1.5 block font-semibold">Payment status</label>
            <div class="flex flex-wrap gap-3">
                <select id="pay" name="pay" required class="flex-1 rounded-xl border border-[#183B32]/15 bg-white px-4 py-2.5">
                    @foreach (['not_paid', 'paid'] as $pay)
                        <option value="{{ $pay }}" @selected($borrow->pay === $pay)>{{ $pay }}</option>
                    @endforeach
                </select>
                <button type="submit" class="cursor-pointer rounded-xl bg-[#155B47] px-5 py-2.5 font-semibold text-white transition hover:bg-[#183B32]">Save payment</button>
            </div>
            @error('pay') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </form>
    </div>
@endsection
