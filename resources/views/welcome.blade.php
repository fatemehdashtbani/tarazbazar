<!DOCTYPE html>
<html lang="fa" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>تاراز بازار — فروشگاه و حسابداری</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap" rel="stylesheet">

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-stone-100 text-stone-900 antialiased">
        <main class="mx-auto flex min-h-screen max-w-4xl flex-col items-center justify-center px-6 py-16 text-center">
            <p class="text-sm font-medium uppercase tracking-widest text-stone-500">تاراز بازار</p>
            <h1 class="mt-4 text-4xl font-semibold tracking-tight sm:text-5xl">فروشگاه و حسابداری، یک‌جا</h1>
            <p class="mt-4 max-w-xl text-stone-600">
                پلتفرم فروش آنلاین برای فروشندگان ایرانی؛ محصولات، فاکتورها، موجودی و فروشگاه عمومی شما در یک حساب.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                @auth
                    @if (auth()->user()->role === \App\Enums\UserRole::Admin)
                        <a href="{{ route('admin.dashboard') }}" class="rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800">داشبورد مدیریت</a>
                    @elseif (auth()->user()->role === \App\Enums\UserRole::Seller)
                        <a href="{{ route('seller.dashboard') }}" class="rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800">داشبورد فروشنده</a>
                    @else
                        <a href="{{ route('storefront') }}" class="rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800">فروشگاه</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800">ورود</a>
                    <a href="{{ route('register') }}" class="rounded-lg border border-stone-300 bg-white px-5 py-2.5 text-sm font-medium text-stone-800 transition hover:bg-stone-50">ثبت‌نام فروشنده</a>
                @endauth
            </div>
        </main>
    </body>
</html>
