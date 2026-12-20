@extends('layouts.home')

@section('title', 'صفحه اصلی')
@section('page-heading', 'صفحه اصلی')
@section('meta_description', 'تراز بازار پلتفرم فروش آنلاین و حسابداری برای فروشندگان ایرانی است. محصولات، فاکتورها، موجودی و فروشگاه عمومی شما در یک حساب.')

@section('navigation')
    @include('layouts.partials.public-navigation', ['active' => 'home'])
@endsection

@section('content')
    <div class="flex w-full flex-col gap-10">
        <section class="mx-auto max-w-3xl text-center">
            <h2 class="text-xl font-semibold leading-tight tracking-tight sm:text-4xl sm:leading-normal">فروش و حسابداری، یکجا و حساب‌شده</h2>
            <p class="mx-auto mt-2 max-w-xl whitespace-nowrap text-[11.5px] leading-6 text-slate-600 sm:mt-2 sm:whitespace-normal sm:text-sm sm:leading-normal dark:text-slate-300">
                پلتفرم فروش آنلاین برای فروشندگان ایرانی<br>
                محصولات، فاکتورها، موجودی و فروشگاه عمومی شما در یک حساب
            </p>
        </section>

        <section class="-mt-[15px] w-full">
            <div id="carousel" class="relative aspect-[3/2] w-full overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm sm:aspect-[936/330] dark:border-slate-800 dark:bg-slate-900">
                @foreach ([
                    ['product-inventory', 'مدیریت کالاها و موجودی'],
                    ['invoices', 'فاکتورهای فروش'],
                    ['storefront', 'فروشگاه عمومی'],
                    ['accounting', 'حسابداری و گزارش‌ها'],
                ] as $index => [$name, $alt])
                    <div class="carousel-slide absolute inset-0 transition-opacity duration-500{{ $index === 0 ? '' : ' opacity-0 pointer-events-none' }}" data-index="{{ $index }}" data-label="اسلاید {{ \App\Support\PersianDigits::of($index + 1) }}: {{ $alt }}">
                        <picture class="block h-full w-full">
                            <source media="(max-width: 639px)" srcset="{{ asset('images/carousel/mobile/'.$name.'.jpg') }}">
                            <img src="{{ asset('images/carousel/'.$name.'.jpg') }}" alt="{{ $alt }}" width="936" height="330" class="h-full w-full object-cover">
                        </picture>
                    </div>
                @endforeach

                <button type="button" id="carousel-prev" aria-label="قبلی" class="absolute right-4 top-1/2 -translate-y-1/2 p-2 text-3xl leading-none text-slate-900/80 drop-shadow-[0_1px_2px_rgba(255,255,255,0.9)] transition hover:text-slate-900">‹</button>
                <button type="button" id="carousel-next" aria-label="بعدی" class="absolute left-4 top-1/2 -translate-y-1/2 p-2 text-3xl leading-none text-slate-900/80 drop-shadow-[0_1px_2px_rgba(255,255,255,0.9)] transition hover:text-slate-900">›</button>
            </div>
            <div id="carousel-dots" class="mt-3 flex items-center justify-center gap-2"></div>
        </section>

        <div class="-mt-[15px] flex flex-wrap items-center justify-center gap-3">
            @auth
                @if (auth()->user()->role === \App\Enums\UserRole::Admin)
                    <a href="{{ route('admin.dashboard') }}" class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white">داشبورد مدیریت</a>
                @elseif (auth()->user()->role === \App\Enums\UserRole::Seller)
                    <a href="{{ route('seller.dashboard') }}" class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white">داشبورد فروشنده</a>
                @else
                    <a href="{{ route('storefront') }}" class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white">فروشگاه</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white">ورود</a>
                <a href="{{ route('register') }}" class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-800 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">ثبت‌نام فروشنده</a>
            @endauth
        </div>

        <section class="mt-4 grid w-full grid-cols-1 gap-4 sm:grid-cols-3">
            @foreach ([
                [number_format($stats['activeStores']), 'فروشگاه فعال'],
                [number_format($stats['products']), 'محصول ثبت‌شده'],
                [number_format($stats['satisfaction']).'٪', 'رضایت کاربران'],
            ] as [$number, $label])
                <div class="rounded-xl border border-slate-300 px-6 py-8 text-center dark:border-white/20">
                    <div class="text-3xl font-extrabold text-slate-900 sm:text-4xl dark:text-white">{{ $number }}</div>
                    <div class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ $label }}</div>
                </div>
            @endforeach
        </section>

        <section class="mt-4 grid w-full grid-cols-1 gap-6 sm:grid-cols-3">
            @foreach ([
                ['feature-management', 'مدیریت آسان', 'فروش، موجودی کالا و گزارش‌های مالی همه در یک پنل.'],
                ['feature-accounting', 'حسابداری خودکار', 'با هر خرید، فاکتور صادر و موجودی انبار به‌روز می‌شود.'],
                ['feature-storefront', 'ویترین اختصاصی', 'صفحه فروشگاه خود را با قالب و محصولات دلخواه بسازید.'],
            ] as [$image, $title, $description])
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <img src="{{ asset('images/features/'.$image.'.webp') }}" alt="{{ $title }}" width="1254" height="1254" class="aspect-square w-full object-cover">
                </div>
            @endforeach
        </section>

        <section class="mt-4 w-full rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="mb-4 text-center text-lg font-semibold text-slate-900 dark:text-white">در سه قدم شروع کنید</h2>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                @foreach ([
                    [1, 'step-register', 'ثبت‌نام کنید', 'در کمتر از یک دقیقه فروشگاه خود را بسازید.'],
                    [2, 'step-add-product', 'محصولات را اضافه کنید', 'کالاها را با قیمت و موجودی وارد کنید.'],
                    [3, 'step-sell', 'بفروشید و حساب کنید', 'گزارش فروش و فاکتورها را در لحظه ببینید.'],
                ] as [$number, $image, $title, $description])
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <div class="relative">
                            <span class="absolute right-3 top-3 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-slate-900 text-sm font-bold text-white shadow dark:bg-white dark:text-slate-900">{{ $number }}</span>
                            <img src="{{ asset('images/steps/'.$image.'.webp') }}" alt="{{ $title }}" width="914" height="751" class="block h-auto w-full object-contain">
                        </div>
                        <div class="p-4">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $title }}</p>
                            <p class="mt-1 text-xs leading-6 text-slate-600 dark:text-slate-400">{{ $description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section id="plans" class="mt-4 w-full scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div class="flex flex-col rounded-xl border border-slate-200 p-5 dark:border-slate-800">
                    <h3 class="text-base font-semibold text-slate-900 dark:text-white">پلن رایگان</h3>
                    <p class="mt-2 text-2xl font-extrabold tabular-nums text-slate-900 dark:text-white">
                        ۰
                        <span class="text-sm font-normal text-slate-500 dark:text-slate-400">تومان</span>
                    </p>
                    <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                        مناسب شروع کار؛ ثبت تا ۵۰ کالا، ۵۰ فاکتور، ۱۰ دسته‌بندی و ۱۰۰ مشتری، بدون امکان افزودن عضو.
                    </p>
                </div>

                <div class="flex flex-col rounded-xl border border-slate-900 p-5 dark:border-slate-100">
                    <h3 class="text-base font-semibold text-slate-900 dark:text-white">پلن ویژه (Pro)</h3>
                    <p class="mt-2 text-2xl font-extrabold tabular-nums text-slate-900 dark:text-white">
                        {{ number_format((float) $proAnnualPrice) }}
                        <span class="text-sm font-normal text-slate-500 dark:text-slate-400">تومان / سالانه</span>
                    </p>
                    <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                        کالا، فاکتور، دسته‌بندی و مشتری نامحدود، با امکان افزودن اعضای فروشگاه.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex justify-center">
                <a href="{{ route('plans') }}" class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-800 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">مقایسه کامل پلن‌ها</a>
            </div>
        </section>

        <section id="testimonials" aria-labelledby="testimonials-title" class="mt-4 w-full scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 id="testimonials-title" class="mb-4 text-center text-lg font-semibold text-slate-900 dark:text-white">نظرات مشتریان</h2>
            @if ($testimonials->isNotEmpty())
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <figure class="flex flex-col rounded-xl bg-slate-50 p-5 dark:bg-slate-800/60">
                            <div class="flex items-center gap-0.5 text-base" aria-label="امتیاز {{ \App\Support\PersianDigits::of($testimonial->rating) }} از ۵">
                                @for ($star = 1; $star <= 5; $star++)
                                    <span class="{{ $star <= $testimonial->rating ? 'text-amber-400' : 'text-slate-300 dark:text-slate-700' }}" aria-hidden="true">★</span>
                                @endfor
                            </div>
                            <blockquote class="mt-3 flex-1 text-sm leading-7 text-slate-600 dark:text-slate-300">
                                {{ $testimonial->body }}
                            </blockquote>
                            <figcaption class="mt-4 border-t border-slate-200 pt-3 text-sm dark:border-slate-700">
                                <span class="block font-semibold text-slate-900 dark:text-white">{{ $testimonial->author_name }}</span>
                                @if (filled($testimonial->author_title))
                                    <span class="mt-0.5 block text-xs text-slate-500 dark:text-slate-400">{{ $testimonial->author_title }}</span>
                                @endif
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            @else
                <p class="rounded-xl bg-slate-50 p-6 text-center text-sm text-slate-600 dark:bg-slate-800/60 dark:text-slate-400">
                    هنوز نظری ثبت نشده است. اولین نظر را شما ثبت کنید.
                </p>
            @endif

            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('testimonials') }}" class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-800 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">مشاهده همه نظرات</a>
                <a href="{{ route('testimonials') }}#testimonial-form" class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white">ثبت نظر</a>
            </div>
        </section>

        <section id="faq-preview" aria-labelledby="faq-preview-title" class="mt-4 w-full scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 id="faq-preview-title" class="mb-4 text-center text-lg font-semibold text-slate-900 dark:text-white">پرسش‌های پرتکرار</h2>
            <div class="flex flex-col divide-y divide-slate-200 dark:divide-slate-800">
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
                            هزینه پلن ویژه (Pro) چقدر است؟
                        </summary>
                        <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                            پلن ویژه سالانه {{ number_format((float) $proAnnualPrice) }} تومان است.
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

            <div class="mt-6 flex justify-center">
                <a href="{{ route('faq') }}" class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-800 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">همه پرسش‌ها</a>
            </div>
        </section>

        <section class="mt-4 flex w-full justify-center">
            <a href="{{ route('register') }}" class="rounded-lg bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white">رایگان شروع کنید</a>
        </section>

        @include('layouts.partials.footer')
    </div>

    <script>
        (function () {
            var slides = document.querySelectorAll('.carousel-slide');
            var dots = document.getElementById('carousel-dots');
            var index = 0;

            function show(i) {
                index = (i + slides.length) % slides.length;
                slides.forEach(function (s, k) {
                    if (k === index) {
                        s.classList.remove('opacity-0', 'pointer-events-none');
                        s.classList.add('opacity-100');
                    } else {
                        s.classList.add('opacity-0', 'pointer-events-none');
                        s.classList.remove('opacity-100');
                    }
                });
                if (dots) {
                    dots.querySelectorAll('button').forEach(function (b, k) {
                        b.classList.toggle('bg-slate-900', k === index);
                        b.classList.toggle('bg-slate-300', k !== index);
                        b.classList.toggle('dark:bg-slate-100', k === index);
                        b.classList.toggle('dark:bg-slate-700', k !== index);
                        if (k === index) {
                            b.setAttribute('aria-current', 'true');
                        } else {
                            b.removeAttribute('aria-current');
                        }
                    });
                }
            }

            if (dots) {
                slides.forEach(function (_, k) {
                    var b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'h-2.5 w-2.5 rounded-full transition ' + (k === 0 ? 'bg-slate-900 dark:bg-slate-100' : 'bg-slate-300 dark:bg-slate-700');
                    b.setAttribute('aria-label', slides[k].dataset.label || ('اسلاید ' + (k + 1)));
                    b.addEventListener('click', function () { show(k); });
                    dots.appendChild(b);
                });
            }

            var prev = document.getElementById('carousel-prev');
            var next = document.getElementById('carousel-next');
            if (prev) { prev.addEventListener('click', function () { show(index - 1); }); }
            if (next) { next.addEventListener('click', function () { show(index + 1); }); }

            var timer = null;

            function start() {
                stop();
                timer = setInterval(function () { show(index + 1); }, 4000);
            }

            function stop() {
                if (timer) {
                    clearInterval(timer);
                    timer = null;
                }
            }

            function pauseWhileInside(el) {
                if (!el) { return; }
                el.addEventListener('mouseenter', stop);
                el.addEventListener('mouseleave', start);
                el.addEventListener('focusin', stop);
                el.addEventListener('focusout', function (e) {
                    if (!el.contains(e.relatedTarget)) { start(); }
                });
            }

            var carousel = document.getElementById('carousel');
            pauseWhileInside(carousel);
            pauseWhileInside(dots);
            start();
        })();
    </script>
@endsection
