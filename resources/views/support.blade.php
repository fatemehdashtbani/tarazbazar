@extends('layouts.home')

@section('title', 'پشتیبانی')
@section('page-heading', 'پشتیبانی')
@section('meta_description', 'پشتیبانی تراز بازار: راه‌های تماس با تیم ما برای ساخت فروشگاه، فاکتور، حسابداری و ارتقا به پلن ویژه (Pro).')

@section('navigation')
    @include('layouts.partials.public-navigation', ['active' => 'support'])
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

        <section id="support-form" class="mx-auto w-full max-w-2xl scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">ارسال پیام به پشتیبانی</h2>
            <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                پیام خود را از همین‌جا بفرستید. لازم نیست به تلگرام یا ایمیل بروید؛ پس از ثبت، کد رهگیری دریافت می‌کنید و می‌توانید پاسخ تیم پشتیبانی را با آن پیگیری کنید.
            </p>

            @if (session('tracking_code'))
                <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300" role="status">
                    کد رهگیری پیام شما:
                    <span dir="ltr" class="font-semibold">{{ session('tracking_code') }}</span>
                    —
                    <a href="{{ route('support.track', ['code' => session('tracking_code')]) }}" class="underline underline-offset-4">مشاهده وضعیت و پاسخ</a>
                </div>
            @endif

            <form method="POST" action="{{ route('support.store') }}" class="mt-5 flex flex-col gap-4">
                @csrf

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="flex flex-col gap-1">
                        <label for="support-name" class="text-sm font-medium text-slate-700 dark:text-slate-200">نام شما</label>
                        <input id="support-name" name="name" type="text" value="{{ old('name', auth()->user()?->name ?? '') }}" required maxlength="255" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-500 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                    </div>

                    <div class="flex flex-col gap-1">
                        <label for="support-phone" class="text-sm font-medium text-slate-700 dark:text-slate-200">شماره تماس</label>
                        <input id="support-phone" name="phone" type="tel" dir="ltr" value="{{ old('phone', auth()->user()?->phone ?? '') }}" required maxlength="30" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-500 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <label for="support-email" class="text-sm font-medium text-slate-700 dark:text-slate-200">ایمیل</label>
                    <input id="support-email" name="email" type="email" dir="ltr" value="{{ old('email', auth()->user()?->email ?? '') }}" required maxlength="255" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-500 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                </div>

                <div class="flex flex-col gap-1">
                    <label for="support-subject" class="text-sm font-medium text-slate-700 dark:text-slate-200">موضوع</label>
                    <input id="support-subject" name="subject" type="text" value="{{ old('subject') }}" required maxlength="255" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-500 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                </div>

                <div class="flex flex-col gap-1">
                    <label for="support-message" class="text-sm font-medium text-slate-700 dark:text-slate-200">متن پیام</label>
                    <textarea id="support-message" name="message" rows="5" required minlength="10" maxlength="5000" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm leading-7 text-slate-800 focus:border-slate-500 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="self-start rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white">
                    ارسال پیام
                </button>
            </form>
        </section>

        <section id="track-ticket" class="mx-auto w-full max-w-2xl rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">پیگیری تیکت پشتیبانی</h2>
            <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                کد رهگیری دریافتی پس از ثبت پیام را وارد کنید تا وضعیت تیکت و پاسخ تیم پشتیبانی را ببینید.
            </p>

            <form method="GET" action="{{ route('support.track') }}" class="mt-4 flex flex-col gap-2 sm:flex-row">
                <div class="flex-1">
                    <label for="support-track-code" class="sr-only">کد رهگیری</label>
                    <input id="support-track-code" name="code" type="text" dir="ltr" required maxlength="20" value="{{ old('code') }}" placeholder="کد رهگیری" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm uppercase text-slate-800 focus:border-slate-500 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                </div>
                <button type="submit" class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white">
                    پیگیری
                </button>
            </form>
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
                        در پلن رایگان می‌توانید تا ۵۰ کالا، ۵۰ فاکتور، ۱۰ دسته‌بندی و ۱۰۰ مشتری ثبت کنید و افزودن عضو ممکن نیست. برای موارد بیشتر، پلن ویژه (Pro) لازم است.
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
