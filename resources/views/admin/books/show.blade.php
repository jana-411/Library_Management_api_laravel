@extends('admin.layouts.app')

@section('title', 'تفاصيل الكتاب')

@section('content')
    <a href="{{ route('admin.books.index') }}" class="text-sm font-semibold text-[#155B47] hover:underline">العودة إلى الكتب</a>
   <a href="{{ route('admin.books.edit', $book->id) }}"
   class="inline-block rounded-xl bg-[#155B47] px-6 py-2.5 font-semibold text-white transition hover:bg-[#183B32]">
    تعديل الكتاب
</a>

    <div class="mt-4 grid gap-6 lg:grid-cols-3">
        <section class="rounded-2xl border-r-8 border-[#155B47] bg-white p-8 shadow-sm lg:col-span-2">
            <div class="mb-6 flex flex-wrap items-start gap-6">

    <img
        src="{{ $book->image
            ? (\Illuminate\Support\Str::startsWith($book->image, ['http://', 'https://'])
                ? $book->image
                : \Illuminate\Support\Facades\Storage::url($book->image))
            : asset('images/book-placeholder.svg') }}"
        alt="غلاف {{ $book->name }}"
        class="h-64 w-44 rounded-xl border border-[#183B32]/10 object-cover shadow-sm"
    >

    <div>
        <h2 class="font-serif text-3xl font-bold">
            <bdi>{{ $book->name }}</bdi>
        </h2>

        <p class="mt-2 text-[#8A9690]">
            تأليف: <bdi>{{ $book->auther->name }}</bdi>
        </p>
    </div>

</div>
            <h2 class="font-serif text-3xl font-bold"><bdi>{{ $book->name }}</bdi></h2>
            <p class="mt-1 text-[#8A9690]">تأليف: <bdi>{{ $book->auther->name }}</bdi></p>

            <h3 class="mt-8 font-semibold">الوصف</h3>
            <p class="mt-2 max-w-prose whitespace-pre-line leading-relaxed text-right" style="unicode-bidi: plaintext">{{ $book->description ?: 'لا يوجد وصف.' }}</p>

            <h3 class="mt-8 font-semibold">التصنيفات</h3>
            <div class="mt-2 flex flex-wrap gap-2">
                @forelse ($book->categories as $category)
                    <span class="rounded-full bg-[#E3F5EF] px-4 py-1 text-sm font-medium text-[#155B47]">{{ $category->name ?? 'التصنيف رقم '.$category->id }}</span>
                @empty
                    <span class="text-[#8A9690]">لا توجد تصنيفات.</span>
                @endforelse
            </div>
        </section>

        <aside class="h-fit rounded-2xl bg-white p-8 shadow-sm">
            <dl class="space-y-6">
                <div>
                    <dt class="text-sm text-[#8A9690]">السعر</dt>
                    <dd class="font-serif text-3xl font-bold">{{ $book->price }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-[#8A9690]">الكمية المتوفرة</dt>
                    <dd class="font-serif text-3xl font-bold">{{ $book->quantity }}</dd>
                </div>
            </dl>
        </aside>
    </div>
@endsection
