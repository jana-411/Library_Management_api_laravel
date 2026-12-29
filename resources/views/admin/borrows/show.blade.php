@extends('admin.layouts.app')

@section('title', 'طلب الاستعارة رقم '.$borrow->id)

@section('content')
    <a href="{{ route('admin.borrows.index') }}" class="text-sm font-semibold text-[#155B47] hover:underline">العودة إلى طلبات الاستعارة</a>

    <div class="mt-4 grid gap-6 lg:grid-cols-2">
        <section class="rounded-2xl bg-white p-6 shadow-sm">
    <h2 class="font-serif text-xl font-bold">المستخدم</h2>

    <div class="mt-5 flex items-center gap-4">
        <img
            src="{{ $borrow->user?->profile?->image
                ? (\Illuminate\Support\Str::startsWith($borrow->user->profile->image, ['http://', 'https://'])
                    ? $borrow->user->profile->image
                    : \Illuminate\Support\Facades\Storage::url($borrow->user->profile->image))
                : asset('images/avatar.jpg') }}"
            alt="صورة المستخدم"
            class="h-20 w-20 rounded-full border border-[#183B32]/15 object-cover"
        >
        <div>
            <p class="font-semibold">
                <bdi>{{ $borrow->user?->name ?? '—' }}</bdi>
            </p>

            <p class="mt-2 text-sm text-[#8A9690]">
                <bdi dir="ltr">{{ $borrow->user?->phone ?? '—' }}</bdi>
            </p>
        </div>
    </div>
</section>

        <section class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="font-serif text-xl font-bold">طلب الاستعارة</h2>
            <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                <dt class="text-[#8A9690]">رقم الاستعارة</dt><dd class="font-semibold">{{ $borrow->id }}</dd>
                <dt class="text-[#8A9690]">العنوان</dt><dd class="font-semibold"><bdi>{{ $borrow->address }}</bdi></dd>
                <dt class="text-[#8A9690]">تاريخ الإنشاء</dt><dd class="font-semibold"><bdi dir="ltr">{{ $borrow->created_at?->format('Y-m-d H:i') }}</bdi></dd>
                <dt class="text-[#8A9690]">حالة الاستعارة</dt><dd class="font-semibold">{{ ['preparing' => 'قيد التجهيز', 'sending' => 'قيد التوصيل', 'recieved' => 'تم الاستلام'][$borrow->status ?? ''] ?? $borrow->status ?? '—' }}</dd>
                <dt class="text-[#8A9690]">حالة الدفع</dt><dd class="font-semibold">{{ ['not_paid' => 'غير مدفوع', 'paid' => 'مدفوع'][$borrow->pay ?? ''] ?? $borrow->pay ?? '—' }}</dd>
            </dl>
        </section>
    </div>

    <section class="mt-6 overflow-x-auto rounded-2xl bg-white shadow-sm">
        <h2 class="p-6 pb-4 font-serif text-xl font-bold">الكتب المستعارة</h2>
        <table class="w-full text-right text-sm">
           <thead class="bg-[#E3F5EF]">
    <tr>
        <th class="px-6 py-3">الصورة</th>
        <th class="px-6 py-3">الاسم</th>
        <th class="px-6 py-3">المؤلف</th>
        <th class="px-6 py-3">السعر</th>
        <th class="px-6 py-3"> تاريخ الإرجاع المتوقع</th>
        <th class="px-6 py-3">تاريخ الإرجاع الفعلي</th>
    </tr>
</thead>
            <tbody class="divide-y divide-[#183B32]/10">
              @forelse ($borrow->books as $book)
    <tr>
        <td class="px-6 py-4">
            <img
                src="{{ $book->image
                    ? (\Illuminate\Support\Str::startsWith($book->image, ['http://', 'https://'])
                        ? $book->image
                        : \Illuminate\Support\Facades\Storage::url($book->image))
                    : asset('images/book-placeholder.svg') }}"
                alt="غلاف {{ $book->name }}"
                class="h-20 w-14 rounded-lg border object-cover"
            >
        </td>

        <td class="px-6 py-4 font-semibold">
            <bdi>{{ $book->name }}</bdi>
        </td>

        <td class="px-6 py-4">
            <bdi>{{ $book->auther->name }}</bdi>
        </td>

        <td class="px-6 py-4">
            {{ $book->price ?? '—' }}
        </td>

        <td class="px-6 py-4">
            <bdi dir="ltr">
                {{ $book->pivot->return_date ?? '—' }}
            </bdi>
        </td>
           <td class="px-6 py-4">
    <bdi dir="ltr">
        {{ $book->pivot->returned_at ?? 'لم يُرجع بعد' }}
    </bdi>
</td>
    </tr>

@empty
    <tr>
        <td colspan="6" class="px-6 py-8 text-center text-[#8A9690]">
            لا يحتوي هذا الطلب على أي كتب.
        </td>
    </tr>
@endforelse
            </tbody>
        </table>
    </section>

    {{-- Two separate forms, so each value can be saved on its own --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <form method="POST" action="{{ route('admin.borrows.update', $borrow->id) }}" class="rounded-2xl bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            <label for="status" class="mb-1.5 block font-semibold">حالة الاستعارة</label>
            <div class="flex flex-wrap gap-3">
                <select id="status" name="status" required class="flex-1 rounded-xl border border-[#183B32]/15 bg-white px-4 py-2.5">
                    @foreach (['preparing', 'sending', 'recieved'] as $status)
                        <option value="{{ $status }}" @selected($borrow->status === $status) @disabled(! in_array($status, $allowedStatuses))>{{ ['preparing' => 'قيد التجهيز', 'sending' => 'قيد التوصيل', 'recieved' => 'تم الاستلام'][$status ?? ''] ?? $status }}</option>
                    @endforeach
                </select>
                <button type="submit" class="cursor-pointer rounded-xl bg-[#155B47] px-5 py-2.5 font-semibold text-white transition hover:bg-[#183B32]">حفظ الحالة</button>
            </div>
            <p class="mt-2 text-sm text-[#8A9690]">تتقدّم الحالة خطوة واحدة في كل مرة. يؤدي تغييرها إلى «قيد التوصيل» إلى خصم الكتب من المخزون.</p>
            @error('status') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </form>

        <form method="POST" action="{{ route('admin.borrows.update', $borrow->id) }}" class="rounded-2xl bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            <label for="pay" class="mb-1.5 block font-semibold">حالة الدفع</label>
            <div class="flex flex-wrap gap-3">
                <select id="pay" name="pay" required class="flex-1 rounded-xl border border-[#183B32]/15 bg-white px-4 py-2.5">
                    @foreach (['not_paid', 'paid'] as $pay)
                        <option value="{{ $pay }}" @selected($borrow->pay === $pay)>{{ ['not_paid' => 'غير مدفوع', 'paid' => 'مدفوع'][$pay ?? ''] ?? $pay }}</option>
                    @endforeach
                </select>
                <button type="submit" class="cursor-pointer rounded-xl bg-[#155B47] px-5 py-2.5 font-semibold text-white transition hover:bg-[#183B32]">حفظ حالة الدفع</button>
            </div>
            @error('pay') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </form>
    </div>
@endsection
