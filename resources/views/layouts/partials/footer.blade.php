<footer class="mt-10 -mx-4 -mb-6 bg-slate-900 px-6 py-8 text-sm text-slate-300 sm:-mx-8 sm:-mb-4 sm:px-8 dark:bg-black">
    <div class="grid grid-cols-2 gap-x-4 gap-y-8 text-center sm:gap-x-8 sm:text-right lg:grid-cols-5">
        <div class="col-span-2 flex flex-col items-center gap-3 sm:col-span-1 sm:items-start lg:px-4 lg:pr-0">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="تراز بازار" class="h-12 w-auto">
                <span class="text-base font-semibold text-white">تراز بازار</span>
            </a>
            <p class="text-sm leading-6 text-slate-400">فروش و حسابداری، یکجا و حساب‌شده</p>
        </div>

        <nav class="flex flex-col items-center gap-2 sm:items-start lg:border-r lg:border-slate-800 lg:px-6">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">دسترسی سریع</span>
            <a href="{{ route('about') }}" class="transition hover:text-white">درباره ما</a>
            <a href="{{ route('features') }}" class="transition hover:text-white">امکانات</a>
            <a href="{{ route('plans') }}" class="transition hover:text-white">تعرفه‌ها و پلن‌ها</a>
            <a href="{{ route('faq') }}" class="transition hover:text-white">پرسش‌های پرتکرار</a>
        </nav>

        <nav class="flex flex-col items-center gap-2 sm:items-start lg:border-r lg:border-slate-800 lg:px-6">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">حساب کاربری</span>
            <a href="{{ route('login') }}" class="transition hover:text-white">ورود به پنل</a>
            <a href="{{ route('register') }}" class="transition hover:text-white">ثبت‌نام فروشنده</a>
            <a href="{{ route('shop.show', ['store' => 'digistore']) }}" class="transition hover:text-white">مشاهده فروشگاه نمونه</a>
            <a href="{{ route('support') }}" class="transition hover:text-white">پشتیبانی</a>
        </nav>

        <div class="flex flex-col items-center gap-2 text-[13px] sm:items-start sm:text-sm lg:border-r lg:border-slate-800 lg:px-6">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">ارتباط با ما</span>
            <a href="mailto:info@tarazbazaar.ir" class="flex items-center gap-2 transition hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 shrink-0 text-slate-500" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path d="m3 7 9 6 9-6"/>
                </svg>
                <span dir="ltr">info@tarazbazaar.ir</span>
            </a>
            <a href="tel:+989987654321" class="flex items-center gap-2 transition hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 shrink-0 text-slate-500" aria-hidden="true">
                    <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.4 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>
                </svg>
                <span dir="ltr">09987654321</span>
            </a>
        </div>

        <div class="flex flex-col items-center gap-2 text-[13px] sm:items-start sm:text-sm lg:border-r lg:border-slate-800 lg:px-6">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">شبکه‌های اجتماعی</span>
            <a href="https://t.me/tarazbazaar" target="_blank" rel="noopener" class="flex items-center gap-2 transition hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4 shrink-0 text-slate-500" aria-hidden="true">
                    <path d="M21.9 4.3 19.1 19c-.2 1-.8 1.2-1.6.8l-4.4-3.3-2.1 2c-.2.2-.4.4-.9.4l.3-4.5 8.2-7.4c.4-.3-.1-.5-.6-.2L7.8 13.2l-4.4-1.4c-1-.3-1-1 .2-1.4l17-6.6c.8-.3 1.5.2 1.3 1.5z"/>
                </svg>
                <span>تلگرام</span>
            </a>
            <a href="https://instagram.com/tarazbazaar" target="_blank" rel="noopener" class="flex items-center gap-2 transition hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 shrink-0 text-slate-500" aria-hidden="true">
                    <rect x="3" y="3" width="18" height="18" rx="5"/>
                    <circle cx="12" cy="12" r="4"/>
                    <path d="M17.5 6.5h.01"/>
                </svg>
                <span>اینستاگرام</span>
            </a>
            <a href="https://linkedin.com/company/tarazbazaar" target="_blank" rel="noopener" class="flex items-center gap-2 transition hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4 shrink-0 text-slate-500" aria-hidden="true">
                    <path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9h4v12H3zM9 9h3.8v1.7h.1c.5-.9 1.8-1.9 3.6-1.9 3.9 0 4.5 2.4 4.5 5.6V21h-4v-5.7c0-1.4 0-3.1-1.9-3.1s-2.2 1.5-2.2 3V21H9z"/>
                </svg>
                <span>لینکدین</span>
            </a>
        </div>
    </div>

    <div class="mt-8 flex flex-col items-center gap-3 border-t border-slate-800 pt-4 text-center text-xs text-slate-500 sm:flex-row sm:justify-between sm:text-right">
        <span>© {{ \App\Support\PersianDigits::of(now()->year) }} ترازبازار. تمامی حقوق محفوظ است.</span>
        <span class="rounded-full border border-slate-800 bg-slate-800/40 px-3 py-1 text-[11px] text-slate-400">ساخته شده با Laravel &amp; Tailwind CSS</span>
    </div>
</footer>
