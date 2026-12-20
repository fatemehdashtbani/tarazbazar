@extends('layouts.home')

@section('title', 'پرسش‌های پرتکرار')
@section('page-heading', 'پرسش‌های پرتکرار')
@section('meta_description', 'پاسخ پرسش‌های پرتکرار تراز بازار: ساخت فروشگاه، محدودیت پلن رایگان، هزینه پلن ویژه (Pro) و راه‌های تماس با تیم پشتیبانی.')

@section('navigation')
    @include('layouts.partials.public-navigation', ['active' => 'faq'])
@endsection

@section('content')
    <div class="flex w-full flex-col gap-10">
        <section class="mx-auto max-w-3xl text-center">
            <h2 class="text-xl font-semibold leading-tight tracking-tight sm:text-3xl">پرسش‌های پرتکرار</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600 dark:text-slate-300">
                پاسخ پرسش‌های رایج درباره ساخت فروشگاه، پلن‌ها و پشتیبانی.
                اگر پاسخ پرسش خود را پیدا نکردید، به صفحه
                <a href="{{ route('support') }}" class="font-medium text-slate-800 underline underline-offset-2 dark:text-slate-200">پشتیبانی</a>
                بروید.
            </p>
        </section>

        <section class="w-full rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col divide-y divide-slate-200 dark:divide-slate-800">
                <details class="group py-3">
                    <summary class="cursor-pointer list-none text-sm font-semibold text-slate-800 dark:text-slate-100">
                        چطور فروشگاه بسازم؟
                    </summary>
                    <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                        از صفحه
                        <a href="{{ route('register') }}" class="font-medium text-slate-800 underline underline-offset-2 dark:text-slate-200">ثبت‌نام فروشنده</a>
                        ثبت‌نام کنید. فروشگاه شما همان لحظه ساخته می‌شود و وارد پنل می‌شوید.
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
                        هزینه پلن ویژه (Pro) چقدر است؟
                    </summary>
                    <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                        پلن ویژه سالانه {{ number_format((float) $proAnnualPrice) }} تومان است. جزئیات بیشتر در صفحه
                        <a href="{{ route('plans') }}" class="font-medium text-slate-800 underline underline-offset-2 dark:text-slate-200">تعرفه‌ها و پلن‌ها</a>
                        آمده است.
                    </p>
                </details>

                <details class="group py-3">
                    <summary class="cursor-pointer list-none text-sm font-semibold text-slate-800 dark:text-slate-100">
                        چطور پلن را عوض کنم؟
                    </summary>
                    <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                        جابه‌جایی پلن توسط تیم ما انجام می‌شود. از صفحه
                        <a href="{{ route('support') }}" class="font-medium text-slate-800 underline underline-offset-2 dark:text-slate-200">پشتیبانی</a>
                        درخواست دهید.
                    </p>
                </details>

                <details class="group py-3">
                    <summary class="cursor-pointer list-none text-sm font-semibold text-slate-800 dark:text-slate-100">
                        چطور عضو جدید به فروشگاه اضافه کنم؟
                    </summary>
                    <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                        افزودن عضو فقط در پلن ویژه (Pro) فعال است. صاحب فروشگاه از بخش «تیم» در پنل فروشنده می‌تواند عضو اضافه کند و دسترسی او را تعیین کند.
                    </p>
                </details>

                <details class="group py-3">
                    <summary class="cursor-pointer list-none text-sm font-semibold text-slate-800 dark:text-slate-100">
                        آیا کالاهای فروشگاه من برای مشتریان قابل دیدن است؟
                    </summary>
                    <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                        بله. هر فروشگاه یک نشانی عمومی دارد و کالاهای منتشرشده در آن نمایش داده می‌شوند.
                    </p>
                </details>

                <details class="group py-3">
                    <summary class="cursor-pointer list-none text-sm font-semibold text-slate-800 dark:text-slate-100">
                        زمان پاسخ‌گویی پشتیبانی چه موقع است؟
                    </summary>
                    <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                        شنبه تا پنجشنبه، ساعت ۹ تا ۱۷. پیام‌های خارج از این ساعت، روز کاری بعد پاسخ داده می‌شوند.
                    </p>
                </details>

                <details class="group py-3">
                    <summary class="cursor-pointer list-none text-sm font-semibold text-slate-800 dark:text-slate-100">
                        چطور با تیم تراز بازار تماس بگیرم؟
                    </summary>
                    <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                        با ایمیل
                        <a href="mailto:info@tarazbazaar.ir" class="font-medium text-slate-800 underline underline-offset-2 dark:text-slate-200" dir="ltr">info@tarazbazaar.ir</a>
                        یا تلفن
                        <a href="tel:+989987654321" class="font-medium text-slate-800 underline underline-offset-2 dark:text-slate-200" dir="ltr">09987654321</a>
                        در تماس باشید.
                    </p>
                </details>
            </div>
        </section>

        @include('layouts.partials.footer')
    </div>
@endsection
