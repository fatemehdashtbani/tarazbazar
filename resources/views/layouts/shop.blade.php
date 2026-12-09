<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $store->name) — Taraz Bazaar</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @endif
</head>
<body class="min-h-screen bg-stone-50 text-stone-900 antialiased">
    <header class="border-b border-stone-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6">
            <div class="min-w-0">
                <a href="{{ route('shop.show', $store) }}" class="block truncate text-lg font-semibold tracking-tight">
                    {{ $store->name }}
                </a>
                <p class="text-xs uppercase tracking-wider text-stone-500">فروشگاه تاراز بازار</p>
            </div>

            <nav class="flex items-center gap-3">
                <a href="{{ route('shop.orders.index', $store) }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">
                    سفارش‌های من
                </a>
                <a href="{{ route('login') }}" class="hidden text-sm text-stone-500 hover:text-stone-900 sm:inline">
                    ورود فروشندگان
                </a>
                <a
                    href="{{ route('shop.cart.show', $store) }}"
                    class="inline-flex items-center gap-2 rounded-full border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-stone-400 hover:bg-stone-100"
                >
                    سبد خرید
                    <span class="inline-flex min-w-6 justify-center rounded-full bg-stone-900 px-1.5 py-0.5 text-xs font-semibold text-white">
                        {{ $cartCount ?? 0 }}
                    </span>
                </a>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        @if (session('status'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                <ul class="flex flex-col gap-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-stone-200 py-8">
        <p class="mx-auto max-w-6xl px-4 text-sm text-stone-500 sm:px-6">
            قدرت‌گرفته از تاراز بازار
        </p>
    </footer>
</body>
</html>
