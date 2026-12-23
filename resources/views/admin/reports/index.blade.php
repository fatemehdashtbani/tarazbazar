@use('App\Support\PersianDigits')

@extends('layouts.admin')

@section('title', 'گزارش مالی')
@section('page-heading', 'گزارش مالی')

@section('content')
    @php
        $filterParams = array_filter(['from' => $from, 'to' => $to], fn ($value): bool => $value !== '');
    @endphp

    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold tracking-tight">گزارش مالی پلتفرم</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">فروش ماه‌به‌ماه، سهم پلن‌ها از فروشگاه‌ها و فروش و درآمد اشتراک به تفکیک ماه. بازه: {{ $periodLabel }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('admin.reports.export', $filterParams) }}"
                class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
            >
                خروجی CSV گزارش مالی
            </a>
            <a
                href="{{ route('admin.plans.payments.export') }}"
                class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
            >
                خروجی CSV پرداخت‌ها
            </a>
            <a
                href="{{ route('admin.support-tickets.export') }}"
                class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
            >
                خروجی CSV تیکت‌ها
            </a>
        </div>
    </div>

    <form
        method="GET"
        action="{{ route('admin.reports.index') }}"
        class="mb-6 flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-end dark:border-slate-800 dark:bg-slate-900"
    >
        <div class="sm:w-48">
            <label for="report-from" class="text-xs text-slate-500 dark:text-slate-400">از تاریخ (شمسی)</label>
            <input
                id="report-from"
                name="from"
                type="text"
                dir="ltr"
                value="{{ $from }}"
                placeholder="۱۴۰۵/۱۰/۱۰"
                class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
            >
        </div>
        <div class="sm:w-48">
            <label for="report-to" class="text-xs text-slate-500 dark:text-slate-400">تا تاریخ (شمسی)</label>
            <input
                id="report-to"
                name="to"
                type="text"
                dir="ltr"
                value="{{ $to }}"
                placeholder="۱۴۰۵/۱۰/۱۰"
                class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
            >
        </div>
        <div class="flex items-center gap-2">
            <button
                type="submit"
                class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
            >
                اعمال فیلتر
            </button>
            @if ($from !== '' || $to !== '')
                <a
                    href="{{ route('admin.reports.index') }}"
                    class="px-2 py-2 text-sm text-slate-500 underline-offset-4 hover:text-slate-900 hover:underline dark:text-slate-400 dark:hover:text-white"
                >
                    پاک کردن
                </a>
            @endif
        </div>
    </form>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="خلاصه مالی">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">کل فروش فروشگاه‌ها</p>
            <p class="mt-2 text-2xl font-semibold tabular-nums">{{ number_format($salesTotal) }} <span class="text-sm font-normal text-slate-500 dark:text-slate-400">تومان</span></p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">کل درآمد اشتراک Pro</p>
            <p class="mt-2 text-2xl font-semibold tabular-nums">{{ number_format($subscriptionTotal) }} <span class="text-sm font-normal text-slate-500 dark:text-slate-400">تومان</span></p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">کل فروشگاه‌ها</p>
            <p class="mt-2 text-2xl font-semibold tabular-nums">{{ PersianDigits::of($totalStores) }}</p>
        </div>
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <h3 class="text-base font-semibold">سهم پلن‌ها</h3>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">سهم هر پلن از تعداد فروشگاه‌ها و از فروش فروشگاه‌ها در بازه انتخاب‌شده.</p>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            @foreach ($planShares as $share)
                <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-800">
                    <div class="flex items-center justify-between gap-2">
                        <p class="font-semibold">{{ $share['plan']->label() }}</p>
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium tabular-nums dark:bg-slate-800">{{ PersianDigits::of($share['share']) }}٪ از فروشگاه‌ها</span>
                    </div>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                        تعداد فروشگاه: <span class="font-semibold tabular-nums">{{ PersianDigits::of($share['stores']) }}</span>
                    </p>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                        فروش کل: <span class="font-semibold tabular-nums">{{ number_format($share['sales']) }}</span> تومان
                    </p>
                    <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                        <div class="h-full rounded-full bg-slate-900 dark:bg-slate-100" style="width: {{ $share['share'] }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h3 class="text-base font-semibold">فروش ماه‌به‌ماه</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">مجموع فاکتورهای فروش همه فروشگاه‌ها — مجموع بازه: {{ number_format($monthlySalesTotal) }} تومان</p>
            </header>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">ماه</th>
                            <th scope="col" class="px-5 py-3 font-medium">فروش (تومان)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach (array_reverse($monthlySales) as $month)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-3">{{ $month['label'] }}</td>
                                <td class="px-5 py-3 tabular-nums">{{ number_format($month['value']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h3 class="text-base font-semibold">درآمد اشتراک به تفکیک ماه</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">مجموع پرداخت‌های موفق Pro — مجموع بازه: {{ number_format($monthlySubscriptionTotal) }} تومان</p>
            </header>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">ماه</th>
                            <th scope="col" class="px-5 py-3 font-medium">درآمد اشتراک (تومان)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach (array_reverse($monthlySubscriptions) as $month)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-3">{{ $month['label'] }}</td>
                                <td class="px-5 py-3 tabular-nums">{{ number_format($month['value']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
