@extends('admin.layouts.app')

@section('title', 'Borrow Requests')

@section('content')
    <div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#E3F5EF]">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Address</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Payment</th>
                    <th class="px-4 py-3">Created</th>
                    <th class="px-4 py-3"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#183B32]/10">
                @forelse ($borrows as $borrow)
                    <tr class="transition hover:bg-[#F8F2E8]/60">
                        <td class="px-4 py-4 text-[#8A9690]">{{ $borrow->id }}</td>
                        <td class="px-4 py-4 font-semibold">{{ $borrow->user?->name ?? '—' }}</td>
                        <td class="px-4 py-4">{{ $borrow->user?->phone ?? '—' }}</td>
                        <td class="px-4 py-4">{{ $borrow->address }}</td>
                        <td class="px-4 py-4">
                            <span class="whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ match ($borrow->status) { 'sending' => 'bg-sky-100 text-sky-800', 'recieved' => 'bg-[#E3F5EF] text-[#155B47]', default => 'bg-amber-100 text-amber-800' } }}">{{ $borrow->status ?? '—' }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <span class="whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $borrow->pay === 'paid' ? 'bg-[#E3F5EF] text-[#155B47]' : 'bg-red-100 text-red-800' }}">{{ $borrow->pay ?? '—' }}</span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">{{ $borrow->created_at?->format('Y-m-d') }}</td>
                        <td class="whitespace-nowrap px-4 py-4 text-right">
                            <a href="{{ route('admin.borrows.show', $borrow->id) }}" class="font-semibold text-[#155B47] hover:underline">View Details</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-10 text-center text-[#8A9690]">No borrow requests yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
