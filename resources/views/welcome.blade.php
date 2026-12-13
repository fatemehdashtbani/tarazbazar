@extends('layouts.home')

@section('title', 'صفحه اصلی')
@section('page-heading', 'صفحه اصلی')

@section('navigation')
    <a href="{{ url('/') }}" class="flex items-center gap-2 rounded-lg px-4 py-3 text-sm text-white transition hover:bg-white/5">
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
    <div class="flex w-full flex-col gap-14">
        <section class="mx-auto -mt-3 max-w-3xl text-center sm:-mt-5">
            <h2 class="text-xl font-semibold leading-tight tracking-tight sm:text-4xl sm:leading-normal">فروش و حسابداری، یکجا و حساب‌شده</h2>
            <p class="mx-auto mt-2 max-w-xl whitespace-nowrap text-[11.5px] leading-6 text-slate-600 sm:mt-2 sm:whitespace-normal sm:text-sm sm:leading-normal dark:text-slate-300">
                پلتفرم فروش آنلاین برای فروشندگان ایرانی<br>
                محصولات، فاکتورها، موجودی و فروشگاه عمومی شما در یک حساب
            </p>
        </section>

        <section class="-mt-[46px] w-full">
            <div id="carousel" class="relative aspect-[3/2] w-full overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm sm:aspect-[936/330] dark:border-slate-800 dark:bg-slate-900">
                @foreach ([
                    ['product-inventory', 'مدیریت کالاها و موجودی'],
                    ['invoices', 'فاکتورهای فروش'],
                    ['storefront', 'فروشگاه عمومی'],
                    ['accounting', 'حسابداری و گزارش‌ها'],
                ] as $index => [$name, $alt])
                    <div class="carousel-slide absolute inset-0 transition-opacity duration-500{{ $index === 0 ? '' : ' opacity-0 pointer-events-none' }}" data-index="{{ $index }}">
                        <picture class="block h-full w-full">
                            <source media="(max-width: 639px)" srcset="{{ asset('images/carousel/mobile/'.$name.'.jpg') }}">
                            <img src="{{ asset('images/carousel/'.$name.'.jpg') }}" alt="{{ $alt }}" class="h-full w-full object-cover">
                        </picture>
                    </div>
                @endforeach

                <button type="button" id="carousel-prev" aria-label="قبلی" class="absolute right-4 top-1/2 -translate-y-1/2 p-2 text-3xl leading-none text-slate-900/80 drop-shadow-[0_1px_2px_rgba(255,255,255,0.9)] transition hover:text-slate-900">‹</button>
                <button type="button" id="carousel-next" aria-label="بعدی" class="absolute left-4 top-1/2 -translate-y-1/2 p-2 text-3xl leading-none text-slate-900/80 drop-shadow-[0_1px_2px_rgba(255,255,255,0.9)] transition hover:text-slate-900">›</button>
            </div>
            <div id="carousel-dots" class="mt-3 flex items-center justify-center gap-2"></div>
        </section>

        <div class="flex flex-wrap items-center justify-center gap-3 sm:-mt-8">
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

        <section class="grid w-full grid-cols-1 gap-4 sm:grid-cols-3">
            @foreach ([
                ['۱۰۰+', 'فروشگاه فعال'],
                ['۵۰۰۰+', 'محصول ثبت‌شده'],
                ['۹۹٪', 'رضایت کاربران'],
            ] as [$number, $label])
                <div class="rounded-xl border border-slate-300 px-6 py-8 text-center dark:border-white/20">
                    <div class="text-3xl font-extrabold text-slate-900 sm:text-4xl dark:text-white">{{ $number }}</div>
                    <div class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ $label }}</div>
                </div>
            @endforeach
        </section>

        <section class="grid w-full grid-cols-1 gap-6 sm:grid-cols-3">
            @foreach ([
                ['feature-management', 'مدیریت آسان', 'فروش، موجودی کالا و گزارش‌های مالی همه در یک پنل.'],
                ['feature-accounting', 'حسابداری خودکار', 'با هر خرید، فاکتور صادر و موجودی انبار به‌روز می‌شود.'],
                ['feature-storefront', 'ویترین اختصاصی', 'صفحه فروشگاه خود را با قالب و محصولات دلخواه بسازید.'],
            ] as [$image, $title, $description])
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <img src="{{ asset('images/features/'.$image.'.webp') }}" alt="{{ $title }}" class="aspect-square w-full object-cover">
                </div>
            @endforeach
        </section>

        <section class="w-full rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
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
                            <img src="{{ asset('images/steps/'.$image.'.webp') }}" alt="{{ $title }}" class="block h-auto w-full object-contain">
                        </div>
                        <div class="p-4">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $title }}</p>
                            <p class="mt-1 text-xs leading-6 text-slate-600 dark:text-slate-400">{{ $description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section id="plans" class="grid w-full scroll-mt-24 grid-cols-1 gap-6 sm:grid-cols-2">
            @foreach ([
                ['plan-free', 'پلن رایگان'],
                ['plan-pro', 'پلن ویژه (Pro)'],
            ] as [$image, $title])
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <img src="{{ asset('images/plans/'.$image.'.webp') }}" alt="{{ $title }}" class="w-full object-cover">
                </div>
            @endforeach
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
                    });
                }
            }

            if (dots) {
                slides.forEach(function (_, k) {
                    var b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'h-2.5 w-2.5 rounded-full transition ' + (k === 0 ? 'bg-slate-900 dark:bg-slate-100' : 'bg-slate-300 dark:bg-slate-700');
                    b.addEventListener('click', function () { show(k); });
                    dots.appendChild(b);
                });
            }

            var prev = document.getElementById('carousel-prev');
            var next = document.getElementById('carousel-next');
            if (prev) { prev.addEventListener('click', function () { show(index - 1); }); }
            if (next) { next.addEventListener('click', function () { show(index + 1); }); }

            setInterval(function () { show(index + 1); }, 4000);
        })();
    </script>
@endsection
