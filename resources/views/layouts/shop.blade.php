<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $store->name) — تراز بازار</title>

    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('favicon.png') }}">
    <link rel="icon" type="image/x-icon" sizes="any" href="{{ asset('favicon.ico') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @endif

    <script>
        (function () {
            try {
                var stored = localStorage.getItem('panel-theme');

                if (stored === 'dark' || (! stored && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (error) {}
        })();
    </script>
</head>
<body class="min-h-screen bg-stone-50 text-stone-900 antialiased dark:bg-slate-950 dark:text-slate-100">
    <header class="sticky top-0 z-30 border-b border-stone-200 bg-white/95 backdrop-blur dark:border-slate-800 dark:bg-slate-900/95">
        <div class="mx-auto max-w-6xl px-4 py-3 sm:px-6">
            <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('shop.show', $store) }}" class="flex min-w-0 flex-1 items-center gap-3">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="تراز بازار"
                    class="h-10 w-auto shrink-0"
                >
                <span class="min-w-0">
                    <span class="block truncate text-base font-semibold tracking-tight">{{ $store->name }}</span>
                    <span class="block text-[11px] uppercase tracking-wider text-stone-500 dark:text-slate-400">فروشگاه تراز بازار</span>
                </span>
            </a>

            <nav class="flex w-full items-center justify-between gap-2 sm:w-auto sm:justify-end sm:gap-3">
                <a href="{{ route('shop.orders.index', $store) }}" class="text-sm font-medium text-stone-600 hover:text-stone-900 dark:text-slate-300 dark:hover:text-white">
                    سفارش‌های من
                </a>
                <a href="{{ route('login') }}" class="hidden text-sm text-stone-500 hover:text-stone-900 sm:inline dark:text-slate-400 dark:hover:text-white">
                    ورود فروشندگان
                </a>
                <button
                    type="button"
                    id="shop-search-toggle"
                    aria-label="جستجوی محصول"
                    aria-expanded="{{ request()->filled('q') ? 'true' : 'false' }}"
                    class="rounded-full border border-stone-300 bg-white p-2 text-stone-600 transition hover:border-stone-400 hover:bg-stone-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="h-5 w-5" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-3.5-3.5"/>
                    </svg>
                </button>
                <a
                    href="{{ route('shop.cart.show', $store) }}"
                    class="inline-flex items-center gap-2 rounded-full border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-stone-400 hover:bg-stone-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    سبد خرید
                    <span class="inline-flex min-w-6 justify-center rounded-full bg-stone-900 px-1.5 py-0.5 text-xs font-semibold text-white dark:bg-slate-100 dark:text-slate-900">
                        {{ $cartCount ?? 0 }}
                    </span>
                </a>
                @include('layouts.partials.theme-toggle')
            </nav>
            </div>

            <form
                id="shop-search-form"
                method="GET"
                action="{{ route('shop.show', $store) }}"
                @class(['mt-3', 'hidden' => ! request()->filled('q')])
            >
                <div class="relative">
                    <label for="shop-search-input" class="sr-only">جستجوی محصول</label>
                    <input
                        id="shop-search-input"
                        name="q"
                        type="search"
                        value="{{ request('q') }}"
                        placeholder="نام محصول را برای جستجو بنویسید..."
                        class="w-full rounded-full border border-stone-300 bg-white py-2.5 pr-4 pl-24 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-stone-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:focus:border-slate-500"
                    >
                    <button
                        type="submit"
                        class="absolute inset-y-1 left-1 rounded-full bg-stone-900 px-4 text-xs font-semibold text-white transition hover:bg-stone-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                    >
                        جستجو
                    </button>
                </div>
            </form>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        @if (session('status'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300" role="alert">
                <ul class="flex flex-col gap-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-stone-200 py-8 dark:border-slate-800">
        <p class="mx-auto max-w-6xl px-4 text-sm text-stone-500 sm:px-6 dark:text-slate-400">
            قدرت‌گرفته از تراز بازار
        </p>
    </footer>

    <script>
        (function () {
            var searchToggle = document.getElementById('shop-search-toggle');
            var searchForm = document.getElementById('shop-search-form');
            var searchInput = document.getElementById('shop-search-input');

            if (searchToggle && searchForm) {
                searchToggle.addEventListener('click', function () {
                    var hidden = searchForm.classList.toggle('hidden');

                    searchToggle.setAttribute('aria-expanded', hidden ? 'false' : 'true');

                    if (! hidden && searchInput) {
                        searchInput.focus();
                    }
                });
            }

            var toggle = document.getElementById('panel-theme-toggle');

            if (! toggle) {
                return;
            }

            toggle.addEventListener('click', function () {
                var dark = document.documentElement.classList.toggle('dark');

                try {
                    localStorage.setItem('panel-theme', dark ? 'dark' : 'light');
                } catch (error) {}
            });
        })();
    </script>
</body>
</html>
