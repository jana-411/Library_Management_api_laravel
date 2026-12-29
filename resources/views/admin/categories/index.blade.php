@extends('admin.layouts.app')

@section('title', 'التصنيفات')

@section('content')

    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold text-[#183B32]">التصنيفات</h2>

        <a href="{{ route('admin.categories.create') }}"
           class="rounded-xl bg-[#155B47] px-6 py-3 font-semibold text-white transition hover:bg-[#183B32]">
            + إضافة تصنيف
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white shadow-sm">

        <table class="w-full text-right">

            <thead class="bg-[#E3F5EF] text-[#183B32]">
                <tr>
                    <th class="px-5 py-4">المعرّف</th>
                    <th class="px-5 py-4">اسم التصنيف</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse ($categories as $category)
                    <tr class="transition hover:bg-[#F8F2E8]">

                        <td class="px-5 py-4 text-gray-500">
                            {{ $category->id }}
                        </td>

                        <td class="px-5 py-4 font-semibold text-[#183B32]">
                            <bdi>{{ $category->name }}</bdi>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-5 py-8 text-center text-gray-500">
                            لا توجد تصنيفات حالياً.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

@endsection
