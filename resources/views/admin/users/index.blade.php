@extends('admin.layouts.app')

@section('title', 'المستخدمون')

@section('content')
    <div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
        <table class="w-full text-right text-sm">
            <thead class="bg-[#E3F5EF]">
                <tr>
                    <th class="px-5 py-3">المعرّف</th>
                    <th class="px-5 py-3">الصورة</th>
                    <th class="px-5 py-3">الاسم</th>
                    <th class="px-5 py-3">الهاتف</th>
                    <th class="px-5 py-3">الدور</th>
                    <th class="px-5 py-3">تاريخ التسجيل</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#183B32]/10">
                @forelse ($users as $user)
                    <tr class="transition hover:bg-[#F8F2E8]/60">
                        <td class="px-5 py-4 text-[#8A9690]">{{ $user->id }}</td>
                        <td class="px-5 py-4">
    <img
        src="{{ $user->profile?->image
            ? (\Illuminate\Support\Str::startsWith($user->profile->image, ['http://', 'https://'])
                ? $user->profile->image
                : \Illuminate\Support\Facades\Storage::url($user->profile->image))
            : asset('images/avatar.jpg') }}"
        alt="صورة {{ $user->name }}"
        class="h-12 w-12 rounded-full border border-[#183B32]/15 object-cover"
    >
</td>
                        <td class="px-5 py-4 font-semibold"><bdi>{{ $user->name ?? '—' }}</bdi></td>
                        <td class="px-5 py-4"><bdi dir="ltr">{{ $user->phone }}</bdi></td>
                        <td class="px-5 py-4">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $user->role === 'admin' ? 'bg-[#155B47] text-white' : 'bg-[#E3F5EF] text-[#155B47]' }}">{{ ['admin' => 'مدير', 'user' => 'مستخدم'][$user->role ?? ''] ?? $user->role }}</span>
                        </td>
                        <td class="px-5 py-4"><bdi dir="ltr">{{ $user->created_at?->format('Y-m-d') ?? '—' }}</bdi></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-[#8A9690]">لا يوجد مستخدمون.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
