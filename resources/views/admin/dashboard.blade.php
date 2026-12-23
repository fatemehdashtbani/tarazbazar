@use('App\Enums\StorePlan')
@use('App\Enums\StoreStatus')
@use('App\Support\JalaliDate')
@use('App\Support\PersianDigits')

@extends('layouts.admin')

@section('title', 'داشبورد مدیریت')
@section('page-heading', 'داشبورد مدیریت')

@section('content')
    @php
        $canManageStores = auth()->user()->hasAdminPermission(\App\Enums\AdminPermission::Stores);
        $filterParams = array_filter([
            'q' => $search,
            'plan' => $plan,
            'status' => $status,
            'range' => $range,
        ], fn ($value): bool => $value !== '');

        $chartValues = $salesChart['values'];
        $chartLabels = $salesChart['labels'];
        $chartTooltips = $salesChart['tooltips'] ?? $chartLabels;
        $chartTotal = (float) array_sum($chartValues);
        $chartMax = max(1, max($chartValues));
        $chartWidth = 720;
        $chartHeight = 240;
        $chartPadX = 18;
        $chartPadTop = 16;
        $chartPadBottom = 34;
        $chartPlotHeight = $chartHeight - $chartPadTop - $chartPadBottom;
        $chartCount = max(1, count($chartValues));
        $chartPlotWidth = $chartWidth - 2 * $chartPadX;
        $chartSlot = $chartPlotWidth / $chartCount;
        $chartBarWidth = $chartSlot * ($chartMode === 'daily' ? 0.6 : 0.55);
        $chartBars = [];

        foreach ($chartValues as $index => $value) {
            $barHeight = ((float) $value / $chartMax) * $chartPlotHeight;
            // RTL: the oldest point goes on the right and the newest on the left.
            $slotIndex = $chartCount - 1 - $index;
            $centerX = $chartPadX + ($slotIndex * $chartSlot) + ($chartSlot / 2);
            $chartBars[] = [
                'x' => round($centerX - $chartBarWidth / 2, 1),
                'center_x' => round($centerX, 1),
                'slot_x' => round($chartPadX + ($slotIndex * $chartSlot), 1),
                'slot_width' => round($chartSlot, 1),
                'y' => round($chartPadTop + $chartPlotHeight - $barHeight, 1),
                'width' => round($chartBarWidth, 1),
                'height' => round($barHeight, 1),
                'label' => $chartLabels[$index],
                'tooltip' => $chartTooltips[$index],
                'value' => (float) $value,
            ];
        }
    @endphp

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="خلاصه پلتفرم">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">کل فروشگاه‌ها</p>
            <p class="mt-2 text-3xl font-semibold">{{ $stats['stores'] }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">فروشگاه‌های فعال</p>
            <p class="mt-2 text-3xl font-semibold">{{ $stats['active'] }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">فروشگاه‌های ویژه</p>
            <p class="mt-2 text-3xl font-semibold">{{ $stats['pro'] }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">فروش کل سایت ها</p>
            <p class="mt-2 text-3xl font-semibold tabular-nums">{{ number_format($stats['revenue']) }}</p>
            @if ($range !== '')
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">بازه: {{ $ranges[$range] }}</p>
            @endif
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">درآمد اشتراک پلتفرم</p>
            <p class="mt-2 text-3xl font-semibold tabular-nums">{{ number_format($stats['subscription_revenue']) }}</p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">تومان — مجموع پرداخت‌های ارتقا به پلن Pro</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">فروشگاه‌های ویژه / نرخ تبدیل</p>
            <p class="mt-2 text-3xl font-semibold tabular-nums">{{ PersianDigits::of($stats['conversion']) }}٪</p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">سهم فروشگاه‌های Pro از کل فروشگاه‌ها</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">پیگیری تیم پشتیبانی</p>
            <p class="mt-2 text-sm text-slate-700 dark:text-slate-200">
                در آستانه انقضای اشتراک:
                <span class="font-semibold">{{ PersianDigits::of($followUps['expiring']->count()) }} فروشگاه</span>
            </p>
            <p class="mt-1 text-sm text-slate-700 dark:text-slate-200">
                نزدیک به سقف ۵۰ محصول/فاکتور:
                <span class="font-semibold">{{ PersianDigits::of($alerts['near_limit']->count()) }} مورد</span>
            </p>
            @if ($followUps['expiring']->isNotEmpty())
                <ul class="mt-2 flex flex-col gap-1 text-xs text-slate-500 dark:text-slate-400">
                    @foreach ($followUps['expiring']->take(3) as $expiringStore)
                        <li>
                            <a href="{{ route('admin.stores.show', $expiringStore) }}" class="underline-offset-4 hover:underline">{{ $expiringStore->name }}</a>
                            — {{ $expiringStore->pro_expires_at ? JalaliDate::format($expiringStore->pro_expires_at, '{Y}/{m}/{d}') : '—' }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900" aria-label="نمودار فروش">
        <header class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold">نمودار فروش</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    {{ $chartMode === 'monthly' ? 'فروش ۱۲ ماه اخیر همه فروشگاه‌ها' : 'فروش ۱۴ روز اخیر همه فروشگاه‌ها' }}
                    — مجموع: {{ number_format($chartTotal) }} تومان
                </p>
            </div>

            <div class="flex items-center gap-1 rounded-lg border border-slate-200 p-1 text-xs dark:border-slate-700">
                <a
                    href="{{ route('admin.dashboard', array_merge($filterParams, ['chart' => 'daily'])) }}"
                    @class([
                        'rounded-md px-3 py-1.5 font-medium transition',
                        'bg-slate-900 text-white dark:bg-slate-100 dark:text-slate-900' => $chartMode === 'daily',
                        'text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white' => $chartMode !== 'daily',
                    ])
                >
                    روزانه
                </a>
                <a
                    href="{{ route('admin.dashboard', array_merge($filterParams, ['chart' => 'monthly'])) }}"
                    @class([
                        'rounded-md px-3 py-1.5 font-medium transition',
                        'bg-slate-900 text-white dark:bg-slate-100 dark:text-slate-900' => $chartMode === 'monthly',
                        'text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white' => $chartMode !== 'monthly',
                    ])
                >
                    ماهانه
                </a>
            </div>
        </header>

        @if ($chartTotal <= 0)
            <p class="px-5 py-10 text-center text-sm text-slate-500 dark:text-slate-400">در این بازه فروشی ثبت نشده است.</p>
        @else
            <div id="sales-chart" class="relative mt-4 overflow-x-auto text-slate-700 dark:text-slate-200" dir="rtl">
                <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" class="h-auto w-full min-w-[560px]" role="img" aria-label="نمودار میله‌ای فروش">
                    @foreach ([0, 1, 2, 3, 4] as $grid)
                        @php $gridY = $chartPadTop + ($chartPlotHeight * $grid / 4); @endphp
                        <line
                            x1="{{ $chartPadX }}"
                            y1="{{ $gridY }}"
                            x2="{{ $chartWidth - $chartPadX }}"
                            y2="{{ $gridY }}"
                            stroke="currentColor"
                            stroke-opacity="0.12"
                            stroke-width="1"
                        />
                    @endforeach

                    @foreach ($chartBars as $index => $bar)
                        <g>
                            <rect
                                data-chart-fill="{{ $index }}"
                                x="{{ $bar['x'] }}"
                                y="{{ $bar['y'] }}"
                                width="{{ $bar['width'] }}"
                                height="{{ max(0.0, $bar['height']) }}"
                                rx="3"
                                fill="currentColor"
                                fill-opacity="0.8"
                            >
                                <title>{{ $bar['tooltip'] }}: {{ number_format($bar['value']) }} تومان</title>
                            </rect>
                            <rect
                                data-chart-hit="{{ $index }}"
                                x="{{ $bar['slot_x'] }}"
                                y="{{ $chartPadTop }}"
                                width="{{ $bar['slot_width'] }}"
                                height="{{ $chartPlotHeight }}"
                                fill="transparent"
                                data-chart-label="{{ $bar['tooltip'] }}"
                                data-chart-value="{{ number_format($bar['value']) }}"
                            />
                        </g>

                        @if ($chartMode === 'monthly' || $index % 2 === 0 || $index === $chartCount - 1)
                            <text
                                x="{{ $bar['center_x'] }}"
                                y="{{ $chartHeight - 10 }}"
                                text-anchor="middle"
                                font-size="10"
                                fill="currentColor"
                                fill-opacity="0.75"
                            >{{ $bar['label'] }}</text>
                        @endif
                    @endforeach
                </svg>
                <div
                    id="sales-chart-tooltip"
                    class="pointer-events-none absolute z-10 hidden -translate-x-1/2 -translate-y-full whitespace-nowrap rounded-lg bg-slate-900 px-3 py-2 text-xs font-medium text-white shadow-lg dark:bg-slate-100 dark:text-slate-900"
                    role="status"
                ></div>
            </div>

            <script>
                (function () {
                    var wrap = document.getElementById('sales-chart');
                    var tooltip = document.getElementById('sales-chart-tooltip');

                    if (!wrap || !tooltip) {
                        return;
                    }

                    var hits = wrap.querySelectorAll('[data-chart-hit]');

                    function highlight(activeIndex) {
                        wrap.querySelectorAll('[data-chart-fill]').forEach(function (bar) {
                            bar.setAttribute('fill-opacity', bar.getAttribute('data-chart-fill') === activeIndex ? '1' : '0.8');
                        });
                    }

                    hits.forEach(function (hit) {
                        hit.addEventListener('mouseenter', function () {
                            highlight(hit.getAttribute('data-chart-hit'));
                            tooltip.textContent = hit.getAttribute('data-chart-label') + ': ' + hit.getAttribute('data-chart-value') + ' تومان';
                            tooltip.classList.remove('hidden');
                        });

                        hit.addEventListener('mousemove', function (event) {
                            var rect = wrap.getBoundingClientRect();
                            var x = event.clientX - rect.left + wrap.scrollLeft;
                            var maxX = wrap.scrollLeft + wrap.clientWidth - 80;
                            var y = event.clientY - rect.top + wrap.scrollTop - 10;

                            tooltip.style.left = Math.max(80, Math.min(x, Math.max(80, maxX))) + 'px';
                            tooltip.style.top = Math.max(24, y) + 'px';
                        });

                        hit.addEventListener('mouseleave', function () {
                            tooltip.classList.add('hidden');
                            highlight(null);
                        });
                    });
                })();
            </script>
        @endif
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900" aria-label="گزارش خطا و هشدار">
        <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h2 class="text-base font-semibold">گزارش خطا و هشدار</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">فروشگاه‌های تعلیق‌شده، فروشگاه‌های بدون محصول و فروشگاه‌های نزدیک به سقف پلن.</p>
        </header>

        @if ($alerts['suspended']->isEmpty() && $alerts['without_products']->isEmpty() && $alerts['near_limit']->isEmpty())
            <p class="px-5 py-8 text-center text-sm text-slate-500 dark:text-slate-400">هشدار فعالی وجود ندارد.</p>
        @else
            <div class="grid grid-cols-1 gap-6 p-5 lg:grid-cols-3">
                <div>
                    <h3 class="flex items-center gap-2 text-sm font-semibold">
                        فروشگاه‌های تعلیق‌شده
                        <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700 dark:bg-red-500/10 dark:text-red-300">{{ $alerts['suspended']->count() }}</span>
                    </h3>
                    @forelse ($alerts['suspended'] as $store)
                        <p class="mt-2 text-sm">
                            <a href="{{ route('admin.stores.show', $store) }}" class="text-slate-700 underline-offset-4 hover:underline dark:text-slate-200">{{ $store->name }}</a>
                        </p>
                    @empty
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">موردی نیست.</p>
                    @endforelse
                </div>

                <div>
                    <h3 class="flex items-center gap-2 text-sm font-semibold">
                        فروشگاه‌های بدون محصول
                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">{{ $alerts['without_products']->count() }}</span>
                    </h3>
                    @forelse ($alerts['without_products'] as $store)
                        <p class="mt-2 text-sm">
                            <a href="{{ route('admin.stores.show', $store) }}" class="text-slate-700 underline-offset-4 hover:underline dark:text-slate-200">{{ $store->name }}</a>
                        </p>
                    @empty
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">موردی نیست.</p>
                    @endforelse
                </div>

                <div>
                    <h3 class="flex items-center gap-2 text-sm font-semibold">
                        نزدیک به سقف پلن
                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">{{ $alerts['near_limit']->count() }}</span>
                    </h3>
                    @forelse ($alerts['near_limit'] as $alert)
                        <p class="mt-2 text-sm">
                            <a href="{{ route('admin.stores.show', $alert['store']) }}" class="text-slate-700 underline-offset-4 hover:underline dark:text-slate-200">{{ $alert['store']->name }}</a>
                            <span class="text-slate-500 dark:text-slate-400">— {{ $alert['resource']->label() }}: {{ $alert['count'] }} از {{ $alert['limit'] }}</span>
                        </p>
                    @empty
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">موردی نیست.</p>
                    @endforelse
                </div>
            </div>
        @endif
    </section>

    <form
        method="GET"
        action="{{ route('admin.dashboard') }}"
        class="mt-8 flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center dark:border-slate-800 dark:bg-slate-900"
    >
        <div class="flex-1">
            <label for="stores-search" class="sr-only">جستجوی فروشگاه</label>
            <input
                id="stores-search"
                name="q"
                type="search"
                value="{{ $search }}"
                placeholder="جستجو بر اساس نام فروشگاه..."
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
            >
        </div>

        <div class="sm:w-40">
            <label for="stores-plan" class="sr-only">پلن</label>
            <select
                id="stores-plan"
                name="plan"
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
            >
                <option value="" @selected($plan === '')>همه پلن‌ها</option>
                @foreach (StorePlan::cases() as $planOption)
                    <option value="{{ $planOption->value }}" @selected($plan === $planOption->value)>{{ $planOption->label() }}</option>
                @endforeach
            </select>
        </div>

        <div class="sm:w-40">
            <label for="stores-status" class="sr-only">وضعیت</label>
            <select
                id="stores-status"
                name="status"
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
            >
                <option value="" @selected($status === '')>همه وضعیت‌ها</option>
                @foreach (StoreStatus::cases() as $statusOption)
                    <option value="{{ $statusOption->value }}" @selected($status === $statusOption->value)>{{ $statusOption->label() }}</option>
                @endforeach
            </select>
        </div>

        <div class="sm:w-40">
            <label for="stores-range" class="sr-only">بازه زمانی فروش</label>
            <select
                id="stores-range"
                name="range"
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
            >
                <option value="" @selected($range === '')>همه زمان‌ها</option>
                @foreach ($ranges as $rangeOption => $rangeLabel)
                    <option value="{{ $rangeOption }}" @selected($range === $rangeOption)>{{ $rangeLabel }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button
                type="submit"
                class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
            >
                فیلتر
            </button>

            @if ($search !== '' || $plan !== '' || $status !== '' || $range !== '')
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="px-2 py-2 text-sm text-slate-500 underline-offset-4 hover:text-slate-900 hover:underline dark:text-slate-400 dark:hover:text-white"
                >
                    پاک کردن
                </a>
            @endif
        </div>
    </form>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <header class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <div>
                <h2 class="text-base font-semibold">فروشگاه‌ها</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">وضعیت فروشگاه را تغییر دهید، پلن آن را عوض کنید یا فروشگاه‌های بدون سابقه مالی را حذف کنید.</p>
            </div>
            @if ($canManageStores)
                <a
                    href="{{ route('admin.stores.export', $filterParams) }}"
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    خروجی Excel (CSV)
                </a>
            @endif
        </header>

        @if ($stores->isEmpty())
            <p class="px-5 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                {{ $search !== '' || $plan !== '' || $status !== '' ? 'فروشگاهی با این فیلتر پیدا نشد.' : 'هنوز فروشگاهی ثبت نشده است.' }}
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">فروشگاه</th>
                            <th scope="col" class="px-5 py-3 font-medium">پلن</th>
                            <th scope="col" class="px-5 py-3 font-medium">وضعیت</th>
                            <th scope="col" class="px-5 py-3 font-medium">محصولات</th>
                            <th scope="col" class="px-5 py-3 font-medium">فاکتورها</th>
                            <th scope="col" class="px-5 py-3 font-medium">فروش</th>
                            @if ($canManageStores)
                                <th scope="col" class="px-5 py-3 text-left font-medium">عملیات</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($stores as $store)
                            <tr class="align-top">
                                <td class="px-5 py-4">
                                    <p class="font-medium">{{ $store->name }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">شناسه {{ $store->id }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                        'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' => $store->plan === StorePlan::Free,
                                        'bg-indigo-100 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300' => $store->plan === StorePlan::Pro,
                                    ])>{{ $store->plan->label() }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                        'bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-300' => $store->status === StoreStatus::Active,
                                        'bg-red-100 text-red-700 dark:bg-red-500/10 dark:text-red-300' => $store->status === StoreStatus::Suspended,
                                    ])>{{ $store->status->label() }}</span>
                                </td>
                                <td class="px-5 py-4 tabular-nums">{{ $store->products_count }}</td>
                                <td class="px-5 py-4 tabular-nums">{{ $store->invoices_count }}</td>
                                <td class="px-5 py-4 tabular-nums">{{ number_format((float) ($store->sales_total ?? 0)) }}</td>
                                @if ($canManageStores)
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <a
                                            href="{{ route('admin.stores.show', $store) }}"
                                            class="inline-flex h-8 items-center justify-center whitespace-nowrap rounded-md border border-slate-300 bg-slate-900 px-3 text-xs font-medium text-white transition hover:bg-slate-800 dark:border-slate-700 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                                        >
                                            جزئیات فروشگاه
                                        </a>

                                        @if ($store->status === StoreStatus::Active)
                                            <button
                                                type="button"
                                                data-confirm-open
                                                data-action="{{ route('admin.stores.status.update', $store) }}"
                                                data-method="PATCH"
                                                data-status="suspended"
                                                data-title="تعلیق فروشگاه"
                                                data-description="فروشگاه «{{ $store->name }}» تعلیق شود؟ دلیل تعلیق در گزارش رویدادها ثبت می‌شود."
                                                data-reason-label="دلیل تعلیق"
                                                data-confirm-label="تعلیق فروشگاه"
                                                class="inline-flex h-8 min-w-[5rem] items-center justify-center whitespace-nowrap rounded-md border border-red-300 px-3 text-xs font-medium text-red-700 transition hover:bg-red-50 dark:border-red-500/40 dark:text-red-300 dark:hover:bg-red-500/10"
                                            >
                                                تعلیق
                                            </button>
                                        @else
                                            <form method="POST" action="{{ route('admin.stores.status.update', $store) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="active">
                                                <button
                                                    type="submit"
                                                    class="inline-flex h-8 min-w-[5rem] items-center justify-center whitespace-nowrap rounded-md border border-green-300 px-3 text-xs font-medium text-green-700 transition hover:bg-green-50 dark:border-green-500/40 dark:text-green-300 dark:hover:bg-green-500/10"
                                                >
                                                    فعال‌سازی
                                                </button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('admin.stores.plan.update', $store) }}" class="flex items-center gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <label for="plan-{{ $store->id }}" class="sr-only">پلن {{ $store->name }}</label>
                                            <select
                                                id="plan-{{ $store->id }}"
                                                name="plan"
                                                class="h-8 rounded-md border border-slate-300 bg-white px-2 text-xs dark:border-slate-700 dark:bg-slate-800"
                                            >
                                                @foreach (StorePlan::cases() as $planOption)
                                                    <option value="{{ $planOption->value }}" @selected($store->plan === $planOption)>{{ $planOption->label() }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="inline-flex h-8 items-center justify-center whitespace-nowrap rounded-md border border-slate-300 px-3 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
                                                ذخیره
                                            </button>
                                        </form>

                                        @if ($store->invoices_count > 0)
                                            <span
                                                title="به دلیل وجود فاکتور مالی، امکان حذف وجود ندارد"
                                                class="inline-flex cursor-not-allowed"
                                            >
                                                <button
                                                    type="button"
                                                    disabled
                                                    title="به دلیل وجود فاکتور مالی، امکان حذف وجود ندارد"
                                                    class="inline-flex h-8 items-center justify-center whitespace-nowrap rounded-md border border-slate-300 px-3 text-xs font-medium text-slate-600 opacity-40 dark:border-slate-700 dark:text-slate-300"
                                                >
                                                    حذف
                                                </button>
                                            </span>
                                        @else
                                            <button
                                                type="button"
                                                data-confirm-open
                                                data-action="{{ route('admin.stores.destroy', $store) }}"
                                                data-method="DELETE"
                                                data-title="حذف فروشگاه"
                                                data-description="فروشگاه «{{ $store->name }}» برای همیشه حذف شود؟ این کار برگشت‌پذیر نیست و دلیل حذف ثبت می‌شود."
                                                data-reason-label="دلیل حذف"
                                                data-confirm-label="حذف فروشگاه"
                                                class="inline-flex h-8 items-center justify-center whitespace-nowrap rounded-md border border-slate-300 px-3 text-xs font-medium text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                                            >
                                                حذف
                                            </button>
                                        @endif
                                    </div>
                                </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 px-5 py-4 dark:border-slate-800">
                {{ $stores->links() }}
            </div>
        @endif
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900" aria-label="آخرین فاکتورها">
        <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h2 class="text-base font-semibold">آخرین فاکتورها</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">آخرین فاکتورهای ثبت‌شده در همه فروشگاه‌ها برای پیگیری سریع.</p>
        </header>

        @if ($recentInvoices->isEmpty())
            <p class="px-5 py-8 text-center text-sm text-slate-500 dark:text-slate-400">هنوز فاکتوری ثبت نشده است.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">شماره</th>
                            <th scope="col" class="px-5 py-3 font-medium">فروشگاه</th>
                            <th scope="col" class="px-5 py-3 font-medium">نوع</th>
                            <th scope="col" class="px-5 py-3 font-medium">مشتری</th>
                            <th scope="col" class="px-5 py-3 font-medium">مبلغ (تومان)</th>
                            <th scope="col" class="px-5 py-3 font-medium">تاریخ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($recentInvoices as $invoice)
                            <tr>
                                <td class="px-5 py-3">#{{ $invoice->id }}</td>
                                <td class="px-5 py-3">
                                    @if ($invoice->store !== null)
                                        <a href="{{ route('admin.stores.show', $invoice->store) }}" class="font-medium underline-offset-4 hover:underline">{{ $invoice->store->name }}</a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="px-5 py-3">{{ $invoice->type->label() }}</td>
                                <td class="px-5 py-3">{{ $invoice->customer_name ?? '—' }}</td>
                                <td class="px-5 py-3 tabular-nums">{{ number_format((float) $invoice->total_amount) }}</td>
                                <td class="px-5 py-3 whitespace-nowrap">{{ $invoice->created_at !== null ? JalaliDate::format($invoice->created_at, '{Y}/{m}/{d} {H}:{i}') : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @include('admin.partials.confirm-modal')
@endsection
