@extends('layouts.home')

@section('title', 'درباره تراز بازار')
@section('page-heading', 'درباره تراز بازار')

@section('navigation')
    <a href="{{ url('/') }}" class="flex items-center gap-2 rounded-lg px-4 py-3 text-sm text-slate-400 transition hover:bg-white/5 hover:text-white">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0" aria-hidden="true">
            <path d="M3 12l9-9 9 9"/>
            <path d="M9 21V12h6v9"/>
        </svg>
        صفحه اصلی
    </a>
    <a href="{{ route('about') }}" class="flex items-center gap-2 rounded-lg px-4 py-3 text-sm text-white transition hover:bg-white/5">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" class="h-5 w-5 shrink-0" aria-hidden="true">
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
@endsection

@section('content')
    <section class="mx-auto max-w-4xl scroll-mt-24">
        <h2 class="text-center text-2xl font-semibold tracking-tight sm:text-3xl">درباره تراز بازار</h2>
        <div class="mt-6 space-y-4 text-right text-sm leading-8 text-slate-600 sm:text-base dark:text-slate-300">
            <p class="text-base font-semibold text-slate-800 dark:text-slate-100">
                ترازبازار؛ داستان شکل‌گیری یک راهکار هوشمند
            </p>
            <p>
                در دنیای امروز، فروشگاه‌های آنلاین برای رشد نیاز به داده‌های مالی دقیق دارند و حسابداران
                برای فعالیت به اطلاعات فروش نیاز دارند. اما همیشه یک شکاف بزرگ بین این دو وجود داشته است.
                بسیاری از کسب‌وکارها مجبورند برای فروش از یک سیستم، و برای حسابداری از نرم‌افزار دیگری
                استفاده کنند. ترازبازار با شعار «فروش و حسابداری، یکجا و حساب‌شده» متولد شد تا این شکاف
                را برای همیشه پر کند.
            </p>
            <p>
                تراز بازار برای فروشندگان کوچک و متوسط ساخته شده است. با پلن رایگان شروع کنید و هر وقت
                کسب‌وکارتان رشد کرد، به پلن حرفه‌ای بروید.
            </p>

            <h3 class="mt-6 text-lg font-semibold text-slate-800 dark:text-slate-100">ماموریت و چشم‌انداز ما</h3>
            <p>
                <span class="font-semibold">ماموریت ما:</span> توانمندسازی فروشگاه‌ها و کسب‌وکارها با ارائه
                یک پلتفرم یکپارچه که در آن، هر بار که یک کالا به فروش می‌رسد، به صورت خودکار در دفاتر
                مالی و انبار ثبت شود.
            </p>
            <p>
                <span class="font-semibold">چشم‌انداز ما:</span> تبدیل شدن به استانداردترین نرم‌افزار ابری
                (SaaS) مدیریت فروش و حسابداری در ایران، به گونه‌ای که هیچ فروشنده‌ای برای مدیریت مالی
                کسب‌وکارش به نرم‌افزار دیگری نیاز نداشته باشد.
            </p>

            <h3 class="mt-6 text-lg font-semibold text-slate-800 dark:text-slate-100">چرا ما را انتخاب کنید؟</h3>
            <ul class="list-disc space-y-2 pr-5">
                <li><span class="font-semibold">سادگی در عین کارایی:</span> رابط کاربری روان و فارسی که نیاز به آموزش تخصصی ندارد.</li>
                <li><span class="font-semibold">امنیت و جداسازی داده‌ها:</span> اطلاعات هر فروشگاه کاملاً ایزوله و محرمانه است.</li>
                <li><span class="font-semibold">دسترسی همیشگی:</span> تحت وب بودن سیستم یعنی شما از هر دستگاهی می‌توانید فروشگاه و حساب‌هایتان را مدیریت کنید.</li>
            </ul>

            <p class="mt-6">
                <span class="font-bold">هدف ما</span> ساده‌کردن کار روزانه فروشگاه است. دیگر لازم نیست فروش و حساب را در چند ابزار جدا
                نگه دارید. همه چیز در یک جا ثبت می‌شود و گزارش‌ها آماده‌اند.
            </p>
        </div>
    </section>

    @include('layouts.partials.footer')
@endsection