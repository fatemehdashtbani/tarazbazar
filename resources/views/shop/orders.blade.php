@use('App\Support\JalaliDate')

@extends('layouts.shop')

@section('title', 'سفارش‌های من — '.$store->name)

@section('content')
    <h1 class="text-3xl font-semibold tracking-tight">سفارش‌های من</h1>
    <p class="mt-2 text-stone-500 dark:text-slate-400">سفارش‌هایی که در این نشست ثبت کرده‌اید.</p>

    @if ($invoices->isEmpty())
        <div class="mt-6 rounded-2xl border border-dashed border-stone-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-6 py-16 text-center">
            <p class="text-lg font-medium">هنوز سفارشی ثبت نکرده‌اید.</p>
            <p class="mt-1 text-sm text-stone-500 dark:text-slate-400">پس از تسویه حساب، سفارش‌های شما اینجا نمایش داده می‌شوند.</p>
            <a
                href="{{ route('shop.show', $store) }}"
                class="mt-6 inline-flex rounded-lg bg-stone-900 dark:bg-white dark:text-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800 dark:hover:bg-slate-200"
            >
                رفتن به فروشگاه
            </a>
        </div>
    @else
        <div class="mt-6 overflow-hidden rounded-2xl border border-stone-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
            <table class="min-w-full divide-y divide-stone-200 dark:divide-slate-800 text-sm">
                <thead class="bg-stone-50 dark:bg-slate-800/60 text-right text-xs uppercase tracking-wider text-stone-500 dark:text-slate-400">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-medium">شماره سفارش</th>
                        <th scope="col" class="px-5 py-3 font-medium">تاریخ</th>
                        <th scope="col" class="px-5 py-3 font-medium">مبلغ کل</th>
                        <th scope="col" class="px-5 py-3 font-medium">وضعیت</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-slate-800">
                    @foreach ($invoices as $invoice)
                        <tr>
                            <td class="px-5 py-4 font-medium tabular-nums">#{{ $invoice->id }}</td>
                            <td class="px-5 py-4 text-stone-500 dark:text-slate-400">{{ JalaliDate::format($invoice->created_at, '{Y}/{m}/{d} {H}:{i}') }}</td>
                            <td class="px-5 py-4 tabular-nums">{{ number_format((float) $invoice->total_amount) }} تومان</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center rounded-full bg-emerald-50 dark:bg-emerald-500/10 px-2.5 py-0.5 text-xs font-medium text-emerald-700 dark:text-emerald-300">
                                    تکمیل شده
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
