@extends('layouts.home')

@section('title', 'پشتیبانی')
@section('page-heading', 'پشتیبانی')

@section('navigation')
    <a href="{{ url('/') }}" class="flex items-center gap-2 rounded-lg px-4 py-3 text-sm text-slate-400 transition hover:bg-white/5 hover:text-white">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0" aria-hidden="true">
            <path d="M3 12l9-9 9 9"/>
            <path d="M9 21V12h6v9"/>
        </svg>
        صفحه اصلی
    </a>
    <a href="{{ route('about') }}" class="flex items-center gap-2 rounded-lg px-4 py-3 text-sm text-slate-400 transition hover:bg-white/5 hover:text-white">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 11v5M12 8h.01"/>
        </svg>
        درباره تراز بازار
    </a>
    <a href="{{ route('features') }}" class="flex items-center gap-2 rounded-lg px-4 py-3 text-sm text-slate-400 transition hover:bg-white/5 hover:text-white">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0" aria-hidden="true">
            <path d="M4 6h16M4 12h16M4 18h16"/>
            <circle cx="8" cy="6" r="1.5"/>
            <circle cx="15" cy="12" r="1.5"/>
            <circle cx="10" cy="18" r="1.5"/>
        </svg>
        امکانات تراز بازار
    </a>
    <a href="{{ route('support') }}" class="flex items-center gap-2 rounded-lg px-4 py-3 text-sm text-white transition hover:bg-white/5">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            <path d="M9.5 9a2.5 2.5 0 1 1 3.5 2.3c-.6.3-1 .9-1 1.6v.4"/>
            <path d="M12 17h.01"/>
        </svg>
        پشتیبانی
    </a>
@endsection

@section('content')
    <div class="flex w-full flex-col gap-10">
        <section class="mx-auto max-w-3xl text-center">
            <h2 class="text-xl font-semibold leading-tight tracking-tight sm:text-3xl">پشتیبانی تراز بازار</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600 dark:text-slate-300">
                اگر در استفاده از فروشگاه یا حسابداری سؤالی دارید، با ما در تماس باشید.
                در روزهای کاری، پاسخ می‌دهیم.
            </p>
        </section>

        <section class="grid w-full grid-cols-1 gap-6 sm:grid-cols-3">
            <a href="mailto:info@tarazbazaar.ir" class="flex flex-col items-center gap-3 rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm transition hover:border-slate-300 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="m3 7 9 6 9-6"/>
                    </svg>
                </span>
                <span class="text-sm font-semibold text-slate-900 dark:text-white">ایمیل</span>
                <span class="text-sm text-slate-600 dark:text-slate-400" dir="ltr">info@tarazbazaar.ir</span>
            </a>

            <a href="tel:+989987654321" class="flex flex-col items-center gap-3 rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm transition hover:border-slate-300 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">
                        <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.4 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>
                    </svg>
                </span>
                <span class="text-sm font-semibold text-slate-900 dark:text-white">تلفن</span>
                <span class="text-sm text-slate-600 dark:text-slate-400" dir="ltr">09987654321</span>
            </a>

            <a href="https://t.me/tarazbazaar" target="_blank" rel="noopener" class="flex flex-col items-center gap-3 rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm transition hover:border-slate-300 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5" aria-hidden="true">
                        <path d="M21.9 4.3 19.1 19c-.2 1-.8 1.2-1.6.8l-4.4-3.3-2.1 2c-.2.2-.4.4-.9.4l.3-4.5 8.2-7.4c.4-.3-.1-.5-.6-.2L7.8 13.2l-4.4-1.4c-1-.3-1-1 .2-1.4l17-6.6c.8-.3 1.5.2 1.3 1.5z"/>
                    </svg>
                </span>
                <span class="text-sm font-semibold text-slate-900 dark:text-white">تلگرام</span>
                <span class="text-sm text-slate-600 dark:text-slate-400">@tarazbazaar</span>
            </a>
        </section>

        <section class="w-full rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">پرسش‌های پرتکرار</h2>
            <div class="mt-4 flex flex-col divide-y divide-slate-200 dark:divide-slate-800">
                <details class="group py-3">
                    <summary class="cursor-pointer list-none text-sm font-semibold text-slate-800 dark:text-slate-100">
                        چطور فروشگاه بسازم؟
                    </summary>
                    <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                        از صفحه ثبت‌نام فروشنده ثبت‌نام کنید. فروشگاه شما همان لحظه ساخته می‌شود و وارد پنل می‌شوید.
                    </p>
                </details>
                <details class="group py-3">
                    <summary class="cursor-pointer list-none text-sm font-semibold text-slate-800 dark:text-slate-100">
                        پلن رایگان چه محدودیتی دارد؟
                    </summary>
                    <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                        در پلن رایگان می‌توانید تا ۵۰ کالا ثبت کنید. برای کالای بیشتر، پلن ویژه (Pro) لازم است.
                    </p>
                </details>
                <details class="group py-3">
                    <summary class="cursor-pointer list-none text-sm font-semibold text-slate-800 dark:text-slate-100">
                        زمان پاسخ‌گویی چه موقع است؟
                    </summary>
                    <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                        شنبه تا پنجشنبه، ساعت ۹ تا ۱۷. پیام‌های خارج از این ساعت، روز کاری بعد پاسخ داده می‌شوند.
                    </p>
                </details>
            </div>
        </section>

        @include('layouts.partials.footer')
    </div>
@endsection
