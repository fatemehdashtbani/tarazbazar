<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ورود') — تراز بازار</title>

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
    <div class="flex min-h-screen flex-col">
        <header class="flex items-center justify-between gap-3 px-4 py-4 sm:px-8 sm:py-6">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="تراز بازار" class="h-10 w-auto sm:h-12">
                <span class="flex flex-col">
                    <span class="text-base font-semibold leading-tight text-slate-900 dark:text-white">تراز بازار</span>
                    <span class="text-[11px] text-slate-500 dark:text-slate-400">فروش و حسابداری</span>
                </span>
            </a>

            <div class="flex items-center gap-2">
                <a
                    href="{{ url('/') }}"
                    class="hidden rounded-lg px-3 py-2 text-sm text-slate-600 transition hover:bg-white hover:text-slate-900 sm:inline-flex dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white"
                >
                    صفحه اصلی
                </a>
                @include('layouts.partials.theme-toggle')
            </div>
        </header>

        <main class="flex flex-1 items-center justify-center px-4 pb-10 sm:px-8">
            <div class="grid w-full max-w-5xl overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl lg:grid-cols-2 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-col p-6 sm:p-10">
                    <div class="flex-1">
                        <h1 class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl dark:text-white">@yield('heading')</h1>
                        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">@yield('description')</p>

                        <div class="mt-8">
                            @yield('form')
                        </div>
                    </div>

                    <p class="mt-8 border-t border-slate-200 pt-6 text-center text-sm text-slate-500 dark:border-slate-800 dark:text-slate-400">
                        @yield('alternate')
                    </p>
                </div>

                <aside class="relative hidden overflow-hidden bg-slate-900 p-10 text-slate-300 lg:flex lg:flex-col lg:justify-between dark:bg-slate-950">
                    <div class="absolute -left-16 -top-16 h-56 w-56 rounded-full bg-slate-700/30 blur-2xl dark:bg-slate-800/40" aria-hidden="true"></div>
                    <div class="absolute -bottom-24 -right-10 h-64 w-64 rounded-full bg-slate-700/20 blur-3xl dark:bg-slate-800/30" aria-hidden="true"></div>

                    <div class="relative">
                        <p class="text-2xl font-semibold leading-9 text-white">فروش و حسابداری، یکجا و حساب‌شده</p>
                        <p class="mt-3 text-sm leading-7 text-slate-400">محصولات، فاکتورها، موجودی و فروشگاه عمومی شما در یک حساب.</p>
                    </div>

                    <ul class="relative mt-10 flex flex-col gap-4 text-sm">
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500/15 text-emerald-400">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                            </span>
                            <span>مدیریت کالاها و موجودی انبار</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500/15 text-emerald-400">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                            </span>
                            <span>فاکتور فروش و گزارش‌های مالی</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500/15 text-emerald-400">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                            </span>
                            <span>فروشگاه آنلاین اختصاصی فروشنده</span>
                        </li>
                    </ul>

                    <p class="relative mt-10 text-xs text-slate-500">پلن رایگان برای شروع، بدون هزینه.</p>
                </aside>
            </div>
        </main>
    </div>

    <script>
        (function () {
            var toggle = document.getElementById('panel-theme-toggle');

            if (toggle) {
                toggle.addEventListener('click', function () {
                    var dark = document.documentElement.classList.toggle('dark');

                    try {
                        localStorage.setItem('panel-theme', dark ? 'dark' : 'light');
                    } catch (error) {}
                });
            }

            document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
                button.addEventListener('click', function () {
                    var input = document.getElementById(button.getAttribute('data-password-toggle'));

                    if (!input) {
                        return;
                    }

                    var show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    button.setAttribute('aria-label', show ? 'پنهان کردن رمز عبور' : 'نمایش رمز عبور');
                });
            });
        })();
    </script>
</body>
</html>
