@extends('layouts.home')

@section('title', 'امکانات تراز بازار')
@section('page-heading', 'امکانات تراز بازار')

@section('navigation')
    <a href="{{ url('/') }}" class="flex items-center gap-2 rounded-lg px-4 py-3 text-sm text-slate-400 transition hover:bg-white/5 hover:text-white">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0" aria-hidden="true">
            <path d="M3 12l9-9 9 9"/>
            <path d="M9 21V12h6v9"/>
        </svg>
        صفحه اصلی
    </a>
    <a href="{{ route('about') }}" class="flex items-center gap-2 rounded-lg px-4 py-3 text-sm text-slate-400 transition hover:bg-white/5 hover:text-white">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" class="h-5 w-5 shrink-0" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 11v5M12 8h.01"/>
        </svg>
        درباره تراز بازار
    </a>
    <a href="{{ route('features') }}" class="flex items-center gap-2 rounded-lg px-4 py-3 text-sm text-white transition hover:bg-white/5">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0" aria-hidden="true">
            <path d="M4 6h16M4 12h16M4 18h16"/>
            <circle cx="8" cy="6" r="1.5"/>
            <circle cx="15" cy="12" r="1.5"/>
            <circle cx="10" cy="18" r="1.5"/>
        </svg>
        امکانات تراز بازار
    </a>
@endsection

@section('content')
    <section class="mx-auto max-w-4xl scroll-mt-24">
        <h2 class="text-center text-2xl font-semibold tracking-tight sm:text-3xl">امکانات تراز بازار</h2>

        <div class="mt-8 space-y-8 text-right">
            <div>
                <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">مدیریت فروشگاه و فروش</h3>
                <ul class="mt-3 space-y-2 text-sm leading-7 text-slate-600 sm:text-base dark:text-slate-300">
                    <li>🛍️ <span class="font-semibold">صفحه اختصاصی فروشگاه:</span> هر فروشنده یک ویترین اختصاصی (با آدرس منحصر به فرد) برای معرفی و فروش محصولاتش دارد.</li>
                    <li>📦 <span class="font-semibold">مدیریت پیشرفته محصولات:</span> امکان افزودن، ویرایش و انتشار/پیش‌نویس کردن محصولات با تنظیم قیمت و موجودی.</li>
                    <li>🛒 <span class="font-semibold">سبد خرید هوشمند:</span> تجربه خرید روان برای مشتریان به همراه مدیریت دقیق موجودی در لحظه نهایی شدن خرید.</li>
                </ul>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">حسابداری و انبار</h3>
                <ul class="mt-3 space-y-2 text-sm leading-7 text-slate-600 sm:text-base dark:text-slate-300">
                    <li>📊 <span class="font-semibold">صدور خودکار فاکتور:</span> با هر خرید مشتری، سیستم به صورت خودکار یک فاکتور فروش برای شما صادر می‌کند.</li>
                    <li>📉 <span class="font-semibold">مدیریت لحظه‌ای انبار:</span> موجودی انبار همزمان با ثبت فاکتورهای خرید و فروش، بدون خطای انسانی به‌روزرسانی می‌شود.</li>
                    <li>📈 <span class="font-semibold">داشبورد مالی:</span> مشاهده لحظه‌ای فروش کل، خرید کل، و سود خالص کسب‌وکار در یک نگاه.</li>
                    <li>🔒 <span class="font-semibold">جلوگیری از فروش بیش از موجودی:</span> سیستم حسابداری به گونه‌ای هوشمند طراحی شده که اجازه نمی‌دهد محصولی که موجودی ندارد، فروخته شود.</li>
                </ul>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">مدل قیمت‌گذاری و اشتراک</h3>
                <ul class="mt-3 space-y-2 text-sm leading-7 text-slate-600 sm:text-base dark:text-slate-300">
                    <li>🆓 <span class="font-semibold">پلن رایگان (Free):</span> مناسب شروع کار؛ امکان ثبت تا ۵۰ محصول و استفاده از امکانات پایه.</li>
                    <li>💎 <span class="font-semibold">پلن ویژه (Pro):</span> مناسب فروشگاه‌های در حال رشد؛ بدون محدودیت در تعداد محصولات، همراه با دسترسی به تمام امکانات حسابداری و انبارداری پیشرفته.</li>
                </ul>
            </div>
        </div>
    </section>

    @include('layouts.partials.footer')
@endsection