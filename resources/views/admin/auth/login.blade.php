<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل الدخول | إدارة المكتبة</title>
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen items-center justify-center bg-[#F8F2E8] p-6 text-[#183B32] antialiased">
<main class="w-full max-w-md overflow-hidden rounded-3xl bg-white shadow-lg">
    <div class="bg-[#BCE9E0] px-8 pt-8">
        <div class="flex items-end justify-center gap-1.5 border-b-4 border-[#183B32]" dir="ltr" aria-hidden="true">
            <span class="h-14 w-4 rounded-t bg-[#155B47]"></span>
            <span class="h-20 w-5 rounded-t bg-white"></span>
            <span class="h-16 w-3 rounded-t bg-[#183B32]"></span>
            <span class="h-12 w-5 rounded-t bg-[#E3F5EF]"></span>
            <span class="h-[4.5rem] w-4 rounded-t bg-[#155B47]"></span>
        </div>
    </div>

    <div class="p-8">
        <h1 class="font-serif text-3xl font-bold">إدارة المكتبة</h1>
        <p class="mt-1 text-[#8A9690]">سجّل الدخول لإدارة مكتبتك.</p>

        <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-5">
            @csrf
            <div>
                <label for="phone" class="mb-1.5 block text-sm font-semibold">رقم الهاتف</label>
                <input id="phone" type="tel" dir="ltr" name="phone" value="{{ old('phone') }}" required autofocus autocomplete="username" class="w-full text-right rounded-xl border border-[#183B32]/15 px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]">
                @error('phone') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-1.5 block text-sm font-semibold">كلمة المرور</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" class="w-full rounded-xl border border-[#183B32]/15 px-4 py-2.5 focus:border-[#155B47] focus:outline-none focus:ring-2 focus:ring-[#BCE9E0]">
                @error('password') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full cursor-pointer rounded-xl bg-[#155B47] py-3 font-semibold text-white transition hover:bg-[#183B32]">تسجيل الدخول</button>
        </form>
    </div>
</main>
</body>
</html>
