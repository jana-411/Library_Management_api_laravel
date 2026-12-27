@extends('admin.layouts.app')

@section('title', 'طلبات الاستعارة')

@section('content')
    <div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
        <table class="w-full text-right text-sm">
            <thead class="bg-[#E3F5EF]">
                <tr>
                    <th class="px-4 py-3">المعرّف</th>
                    <th class="px-4 py-3">الصورة</th>
                    <th class="px-4 py-3">المستخدم</th>
                    <th class="px-4 py-3">الهاتف</th>
                    <th class="px-4 py-3">العنوان</th>
                    <th class="px-4 py-3">الحالة</th>
                    <th class="px-4 py-3">الدفع</th>
                    <th class="px-4 py-3">تاريخ الإنشاء</th>
                    <th class="px-4 py-3"><span class="sr-only">الإجراءات</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#183B32]/10">
                @forelse ($borrows as $borrow)
                    <tr class="transition hover:bg-[#F8F2E8]/60">
                        <td class="px-4 py-4 text-[#8A9690]">{{ $borrow->id }}</td>
                        <td class="px-4 py-4">
    <img
        src="{{ $borrow->user?->profile?->image
            ? (\Illuminate\Support\Str::startsWith($borrow->user->profile->image, ['http://', 'https://'])
                ? $borrow->user->profile->image
                : \Illuminate\Support\Facades\Storage::url($borrow->user->profile->image))
            : asset('images/avatar.jpg') }}"
        alt="صورة المستخدم"
        class="h-12 w-12 rounded-full border border-[#183B32]/15 object-cover"
    >
</td>
                        <td class="px-4 py-4 font-semibold"><bdi>{{ $borrow->user?->name ?? '—' }}</bdi></td>
                        <td class="px-4 py-4"><bdi dir="ltr">{{ $borrow->user?->phone ?? '—' }}</bdi></td>
                        <td class="px-4 py-4"><bdi>{{ $borrow->address }}</bdi></td>
                        <td class="px-4 py-4">
                            <span class="whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ match ($borrow->status) { 'sending' => 'bg-sky-100 text-sky-800', 'recieved' => 'bg-[#E3F5EF] text-[#155B47]', default => 'bg-amber-100 text-amber-800' } }}">{{ ['preparing' => 'قيد التجهيز', 'sending' => 'قيد التوصيل', 'recieved' => 'تم الاستلام'][$borrow->status ?? ''] ?? $borrow->status ?? '—' }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <span class="whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $borrow->pay === 'paid' ? 'bg-[#E3F5EF] text-[#155B47]' : 'bg-red-100 text-red-800' }}">{{ ['not_paid' => 'غير مدفوع', 'paid' => 'مدفوع'][$borrow->pay ?? ''] ?? $borrow->pay ?? '—' }}</span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4"><bdi dir="ltr">{{ $borrow->created_at?->format('Y-m-d') }}</bdi></td>
                        <td class="whitespace-nowrap px-4 py-4 text-left">
                            <a href="{{ route('admin.borrows.show', $borrow->id) }}" class="font-semibold text-[#155B47] hover:underline">عرض التفاصيل</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="px-4 py-10 text-center text-[#8A9690]">لا توجد طلبات استعارة بعد.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
