@use('App\Enums\StorePlan')
@use('App\Support\JalaliDate')

@extends('layouts.seller')

@section('title', 'ارتقای اشتراک')
@section('page-heading', 'ارتقای اشتراک')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold tracking-tight">ارتقای اشتراک به پلن ویژه (Pro)</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">پرداخت آنلاین از طریق درگاه انجام می‌شود و پس از تایید، اشتراک Pro به‌صورت خودکار فعال می‌شود.</p>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h3 class="text-base font-semibold">وضعیت فعلی فروشگاه</h3>
            <dl class="mt-4 grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs text-slate-500 dark:text-slate-400">فروشگاه</dt>
                    <dd class="mt-0.5 font-medium">{{ $store->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500 dark:text-slate-400">پلن فعلی</dt>
                    <dd class="mt-0.5 font-medium">{{ $store->plan->label() }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500 dark:text-slate-400">قیمت سالانه Pro</dt>
                    <dd class="mt-0.5 font-medium tabular-nums">{{ number_format($priceToman) }} تومان</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500 dark:text-slate-400">پایان اشتراک فعلی</dt>
                    <dd class="mt-0.5 font-medium">
                        {{ $store->plan === StorePlan::Pro && $store->pro_expires_at !== null ? JalaliDate::format($store->pro_expires_at, '{Y}/{m}/{d}') : '—' }}
                    </dd>
                </div>
            </dl>

            <div class="mt-5 rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm leading-7 text-slate-600 dark:border-slate-800 dark:bg-slate-950/40 dark:text-slate-300">
                در پلن Pro، تعداد کالا، فاکتور، دسته‌بندی و مشتری نامحدود است و امکان افزودن اعضای فروشگاه فعال می‌شود.
                @if ($store->plan === StorePlan::Pro && $store->pro_expires_at !== null && $store->pro_expires_at->isFuture())
                    با پرداخت جدید، یک سال به پایان اشتراک فعلی شما اضافه می‌شود.
                @else
                    با پرداخت موفق، اشتراک Pro برای یک سال از همین امروز فعال می‌شود.
                @endif
            </div>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h3 class="text-base font-semibold">پرداخت آنلاین</h3>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">پس از زدن دکمه پرداخت، به درگاه امن بانکی منتقل می‌شوید. فعال‌سازی Pro فقط بعد از تایید پرداخت انجام می‌شود.</p>

            <form method="POST" action="{{ route('seller.upgrade.checkout') }}" class="mt-4 flex flex-col gap-4">
                @csrf
                <div>
                    <label for="upgrade-coupon" class="text-xs text-slate-500 dark:text-slate-400">کد تخفیف (اختیاری)</label>
                    <input
                        id="upgrade-coupon"
                        name="coupon_code"
                        type="text"
                        dir="ltr"
                        maxlength="50"
                        value="{{ old('coupon_code') }}"
                        placeholder="WELCOME20"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm uppercase text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                </div>
                <button
                    type="submit"
                    class="self-start rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                >
                    پرداخت آنلاین و فعال‌سازی Pro
                </button>
            </form>
        </section>
    </div>

    @if ($payments->isNotEmpty())
        <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h3 class="text-base font-semibold">پرداخت‌های اشتراک</h3>
            </header>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-right text-xs text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th class="px-5 py-3 font-medium">تاریخ</th>
                            <th class="px-5 py-3 font-medium">مبلغ (تومان)</th>
                            <th class="px-5 py-3 font-medium">تخفیف (تومان)</th>
                            <th class="px-5 py-3 font-medium">وضعیت</th>
                            <th class="px-5 py-3 font-medium">کد پیگیری درگاه</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($payments as $payment)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-3">{{ JalaliDate::format($payment->paid_at ?? $payment->created_at, '{Y}/{m}/{d}') }}</td>
                                <td class="px-5 py-3 tabular-nums">{{ number_format((float) $payment->amount) }}</td>
                                <td class="px-5 py-3 tabular-nums">{{ (float) $payment->discount_amount > 0 ? number_format((float) $payment->discount_amount) : '—' }}</td>
                                <td class="px-5 py-3">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                        'bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-300' => $payment->status === 'paid',
                                        'bg-amber-100 text-amber-800 dark:bg-amber-500/10 dark:text-amber-300' => $payment->status === 'pending',
                                        'bg-red-100 text-red-700 dark:bg-red-500/10 dark:text-red-300' => $payment->status === 'failed',
                                    ])>
                                        {{ match ($payment->status) {
                                            'paid' => 'پرداخت موفق',
                                            'pending' => 'در انتظار پرداخت',
                                            'failed' => 'ناموفق',
                                            default => $payment->status,
                                        } }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 font-mono text-xs" dir="ltr">{{ $payment->reference_id ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <p class="mt-6 text-xs text-slate-500 dark:text-slate-400">
        مشاهده مقایسه کامل پلن‌ها در <a href="{{ route('plans') }}" class="underline underline-offset-4">صفحه تعرفه‌ها</a>.
    </p>
@endsection
