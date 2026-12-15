<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    @php
    $seoPageTitle = trim($__env->yieldContent('title')) ?: 'صفحه اصلی';
    $seoTitle = $seoPageTitle.' — تراز بازار';
    $seoDescription = trim($__env->yieldContent('meta_description')) ?: 'تراز بازار پلتفرم فروش آنلاین و حسابداری برای فروشندگان ایرانی است. محصولات، فاکتورها، موجودی و فروشگاه عمومی شما در یک حساب.';
    $seoImage = trim($__env->yieldContent('og_image')) ?: asset('images/carousel/mobile/storefront.jpg');
    $seoUrl = url()->current();
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <link rel="canonical" href="{{ $seoUrl }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="تراز بازار">
    <meta property="og:locale" content="fa_IR">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoUrl }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:image:alt" content="{{ $seoPageTitle }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">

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
                if (stored === 'dark' || (!stored && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (error) {}
        })();
    </script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased dark:bg-slate-950 dark:text-slate-100">
    <div class="flex min-h-screen">
        <div
            id="panel-overlay"
            class="fixed inset-0 z-40 hidden bg-slate-900/50 lg:hidden"
            data-panel-close
        ></div>

        <aside
            id="panel-sidebar"
            class="fixed inset-y-0 right-0 z-50 flex w-72 max-w-[85vw] translate-x-full flex-col overflow-y-auto bg-slate-900 text-slate-300 shadow-2xl transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:translate-x-0 lg:shadow-none"
        >
            <div class="flex items-start justify-between gap-3 border-b border-white/10 px-6 py-6">
                <a href="{{ url('/') }}" class="flex min-w-0 items-center gap-3">
                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="تراز بازار"
                        class="h-12 w-auto shrink-0"
                    >
                    <span class="min-w-0">
                        <span class="block text-base font-semibold text-white">تراز بازار</span>
                        <span class="block text-[11px] uppercase tracking-wider text-slate-400">فروش و حسابداری</span>
                    </span>
                </a>

                <button
                    type="button"
                    data-panel-close
                    aria-label="بستن منو"
                    class="rounded-lg p-2 text-slate-400 transition hover:bg-white/5 hover:text-white lg:hidden"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" class="h-5 w-5" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18"/>
                    </svg>
                </button>
            </div>

            <nav class="flex flex-1 flex-col gap-1 p-3">
                @yield('navigation')
            </nav>

            <div class="border-t border-white/10 p-3">
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center justify-between gap-2 rounded-lg px-4 py-3 text-right text-sm text-slate-400 transition hover:bg-white/5 hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 113.055 122.88" class="order-last h-5 w-5 shrink-0" fill="currentColor" aria-hidden="true"><path d="M53.114,2.457C53.114,1.1,54.643,0,56.527,0s3.413,1.1,3.413,2.457v44.377c0,1.357-1.528,2.457-3.413,2.457 s-3.413-1.1-3.413-2.457V2.457L53.114,2.457z M73.615,19.661c-1.768-0.648-2.675-2.605-2.026-4.373 c0.647-1.767,2.604-2.674,4.372-2.026c10.962,4.015,20.339,11.339,26.924,20.766c6.409,9.174,10.17,20.32,10.17,32.325 c0,15.606-6.329,29.738-16.559,39.969c-10.23,10.229-24.362,16.559-39.969,16.559s-29.739-6.329-39.969-16.559 C6.329,96.091,0,81.959,0,66.353c0-12.005,3.76-23.151,10.169-32.325c6.585-9.427,15.962-16.751,26.924-20.766 c1.767-0.647,3.725,0.26,4.372,2.026c0.648,1.767-0.259,3.725-2.026,4.373c-9.659,3.538-17.913,9.978-23.698,18.259 c-5.619,8.044-8.916,17.846-8.916,28.433c0,13.723,5.564,26.148,14.559,35.143c8.995,8.995,21.42,14.56,35.143,14.56 s26.148-5.564,35.143-14.56c8.995-8.994,14.559-21.42,14.559-35.143c0-10.587-3.297-20.389-8.916-28.433 C91.527,29.638,83.274,23.198,73.615,19.661L73.615,19.661z"/></svg>
                            خروج از حساب
                        </button>
                    </form>
                @else
                    <div class="flex flex-col gap-1">
                        <a href="{{ route('login') }}" class="flex items-center justify-between gap-2 rounded-lg px-4 py-2.5 text-sm text-slate-400 transition hover:bg-white/5 hover:text-white">
                            <span>ورود</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0" aria-hidden="true">
                                <path d="M9 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h4"/>
                                <path d="M16 17l5-5-5-5"/>
                                <path d="M21 12H9"/>
                            </svg>
                        </a>
                        <a href="{{ route('register') }}" class="flex items-center justify-between gap-2 rounded-lg px-4 py-2.5 text-sm text-slate-400 transition hover:bg-white/5 hover:text-white">
                            <span>ثبت‌نام فروشنده</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0" aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M19 8v6M22 11h-6"/>
                            </svg>
                        </a>
                    </div>
                @endauth
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex items-center gap-2 border-b border-slate-200 bg-white/95 px-3 py-3 backdrop-blur sm:gap-3 sm:px-6 dark:border-slate-800 dark:bg-slate-900/95">
                <button
                    type="button"
                    data-panel-open
                    aria-label="باز کردن منو"
                    class="rounded-lg p-2 text-slate-600 transition hover:bg-slate-100 lg:hidden dark:text-slate-300 dark:hover:bg-slate-800"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill="currentColor" class="h-6 w-6" aria-hidden="true">
                        <path d="M28,10H4A1,1,0,0,1,4,8H28a1,1,0,0,1,0,2Z"/>
                        <path d="M28,17H4a1,1,0,0,1,0-2H28a1,1,0,0,1,0,2Z"/>
                        <path d="M28,24H4a1,1,0,0,1,0-2H28a1,1,0,0,1,0,2Z"/>
                    </svg>
                </button>

                <div class="min-w-0 flex-1">
                    <h1 class="hidden truncate text-sm font-semibold sm:block sm:text-base">@yield('page-heading', 'صفحه اصلی')</h1>
                </div>

                @auth
                    <span class="hidden truncate text-sm text-slate-500 sm:inline dark:text-slate-400">{{ auth()->user()->name }}</span>
                @endauth

                @include('layouts.partials.theme-toggle')
            </header>

            <main class="min-w-0 flex-1 px-4 py-6 sm:px-8 sm:py-4">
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

                <div class="mb-5 flex flex-col items-center gap-1 sm:hidden">
                    <a href="{{ url('/') }}" class="flex flex-col items-center gap-1">
                        <img src="{{ asset('images/logo.png') }}" alt="تراز بازار" class="h-20 w-auto">
                        <span class="text-base font-semibold">تراز بازار</span>
                    </a>
                </div>

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            var root = document.documentElement;
            var sidebar = document.getElementById('panel-sidebar');
            var overlay = document.getElementById('panel-overlay');

            function setMenu(open) {
                if (!sidebar) {
                    return;
                }

                sidebar.classList.toggle('translate-x-full', !open);
                sidebar.classList.toggle('translate-x-0', open);

                if (overlay) {
                    overlay.classList.toggle('hidden', !open);
                }

                document.body.classList.toggle('overflow-hidden', open);
            }

            document.querySelectorAll('[data-panel-open]').forEach(function (button) {
                button.addEventListener('click', function () {
                    setMenu(true);
                });
            });

            document.querySelectorAll('[data-panel-close]').forEach(function (button) {
                button.addEventListener('click', function () {
                    setMenu(false);
                });
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    setMenu(false);
                }
            });

            var toggle = document.getElementById('panel-theme-toggle');

            if (toggle) {
                toggle.addEventListener('click', function () {
                    var dark = root.classList.toggle('dark');

                    try {
                        localStorage.setItem('panel-theme', dark ? 'dark' : 'light');
                    } catch (error) {}
                });
            }
        })();
    </script>
</body>
</html>
