@extends('admin.layouts.app')

@section('title', 'Users')

@section('content')
    <div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#E3F5EF]">
                <tr>
                    <th class="px-5 py-3">ID</th>
                    <th class="px-5 py-3">Name</th>
                    <th class="px-5 py-3">Phone</th>
                    <th class="px-5 py-3">Role</th>
                    <th class="px-5 py-3">Registered</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#183B32]/10">
                @forelse ($users as $user)
                    <tr class="transition hover:bg-[#F8F2E8]/60">
                        <td class="px-5 py-4 text-[#8A9690]">{{ $user->id }}</td>
                        <td class="px-5 py-4 font-semibold">{{ $user->name ?? '—' }}</td>
                        <td class="px-5 py-4">{{ $user->phone }}</td>
                        <td class="px-5 py-4">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $user->role === 'admin' ? 'bg-[#155B47] text-white' : 'bg-[#E3F5EF] text-[#155B47]' }}">{{ $user->role }}</span>
                        </td>
                        <td class="px-5 py-4">{{ $user->created_at?->format('Y-m-d') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-[#8A9690]">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
