@extends('layouts.home')

@section('title', 'درباره تراز بازار')
@section('page-heading', 'درباره تراز بازار')
@section('meta_description', 'تراز بازار را بشناسید: هدف ما ساده کردن فروش و حسابداری برای فروشندگان ایرانی است. تیم، داستان و مسیر ما را بخوانید.')

@section('navigation')
    @include('layouts.partials.public-navigation', ['active' => 'about'])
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
                کسب‌وکارتان رشد کرد، به پلن ویژه (Pro) بروید.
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
