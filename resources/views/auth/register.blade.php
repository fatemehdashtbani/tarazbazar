<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ثبت‌نام فروشنده — تاراز بازار</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Vazirmatn', Tahoma, ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-stone-100 text-stone-900 antialiased">
    <main class="mx-auto flex min-h-screen max-w-lg flex-col justify-center px-4 py-10">
        <div class="rounded-2xl border border-stone-200 bg-white p-8 shadow-sm">
            <h1 class="text-2xl font-semibold tracking-tight">ثبت‌نام فروشنده</h1>
            <p class="mt-2 text-sm text-stone-500">با ساخت حساب، فروشگاه شما روی تاراز بازار راه‌اندازی می‌شود.</p>

            @if ($errors->any())
                <div class="mt-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    <ul class="flex flex-col gap-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="mt-6 flex flex-col gap-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-stone-700">نام و نام خانوادگی</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-stone-500 focus:ring-2 focus:ring-stone-200 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-stone-700">ایمیل</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        dir="ltr"
                        class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-left text-sm focus:border-stone-500 focus:ring-2 focus:ring-stone-200 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="store_name" class="block text-sm font-medium text-stone-700">نام فروشگاه</label>
                    <input
                        id="store_name"
                        name="store_name"
                        type="text"
                        value="{{ old('store_name') }}"
                        required
                        class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-stone-500 focus:ring-2 focus:ring-stone-200 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-stone-700">رمز عبور</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-stone-500 focus:ring-2 focus:ring-stone-200 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-stone-700">تکرار رمز عبور</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-stone-500 focus:ring-2 focus:ring-stone-200 focus:outline-none"
                    >
                </div>

                <button
                    type="submit"
                    class="mt-2 inline-flex w-full justify-center rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800"
                >
                    ایجاد حساب فروشنده
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-stone-500">
                قبلاً ثبت‌نام کرده‌اید؟
                <a href="{{ route('login') }}" class="font-medium text-stone-900 underline underline-offset-4">ورود</a>
            </p>
        </div>
    </main>
</body>
</html>
