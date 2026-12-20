@use('App\Enums\StorePlan')
@use('App\Support\PersianDigits')

@extends('layouts.admin')

@section('title', 'مدیریت پلن‌ها')
@section('page-heading', 'مدیریت پلن‌ها')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold tracking-tight">مدیریت پلن‌ها و کدهای تخفیف</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">محدودیت‌های پلن‌ها را ویرایش کنید، دوره آزمایشی Pro فعال کنید، پرداخت اشتراک ثبت کنید و کد تخفیف بسازید.</p>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h3 class="text-base font-semibold">محدودیت‌های پلن‌ها</h3>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">خالی گذاشتن هر خانه یعنی نامحدود. عدد ۰ یعنی آن قابلیت در آن پلن فعال نیست.</p>
        </header>

        <form method="POST" action="{{ route('admin.plans.update') }}" class="p-5">
            @csrf
            @method('PUT')

            <div class="max-w-sm">
                <label for="price-toman" class="text-xs text-slate-500 dark:text-slate-400">قیمت سالانه Pro (تومان)</label>
                <input
                    id="price-toman"
                    name="price_toman"
                    type="number"
                    min="0"
                    required
                    dir="ltr"
                    value="{{ old('price_toman', $priceToman) }}"
                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                >
                @error('price_toman')
                    <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-medium">منبع</th>
                            @foreach (StorePlan::cases() as $planOption)
                                <th scope="col" class="px-4 py-3 font-medium">{{ $planOption->label() }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($resources as $resource)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $resource->label() }}</td>
                                @foreach (StorePlan::cases() as $planOption)
                                    <td class="px-4 py-3">
                                        <label for="limit-{{ $planOption->value }}-{{ $resource->value }}" class="sr-only">{{ $planOption->label() }} {{ $resource->label() }}</label>
                                        <input
                                            id="limit-{{ $planOption->value }}-{{ $resource->value }}"
                                            name="limits[{{ $planOption->value }}][{{ $resource->value }}]"
                                            type="number"
                                            min="0"
                                            dir="ltr"
                                            placeholder="نامحدود"
                                            value="{{ old('limits.'.$planOption->value.'.'.$resource->value, $limits[$planOption->value][$resource->value] ?? '') }}"
                                            class="w-28 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                                        >
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <button
                type="submit"
                class="mt-5 rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
            >
                ذخیره تنظیمات
            </button>
        </form>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h3 class="text-base font-semibold">دوره آزمایشی ۱۴ روزه Pro</h3>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">برای یک فروشگاه خاص به صورت دستی دوره آزمایشی Pro فعال کنید.</p>

            <form method="POST" action="{{ route('admin.plans.trial') }}" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
                @csrf
                <div class="flex-1">
                    <label for="trial-store" class="text-xs text-slate-500 dark:text-slate-400">فروشگاه</label>
                    <select
                        id="trial-store"
                        name="store_id"
                        required
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                        <option value="">انتخاب فروشگاه</option>
                        @foreach ($stores as $storeOption)
                            <option value="{{ $storeOption->id }}" @selected((int) old('store_id') === $storeOption->id)>
                                {{ $storeOption->name }} ({{ $storeOption->plan->label() }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <button
                    type="submit"
                    class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                >
                    فعال‌سازی دوره آزمایشی
                </button>
            </form>

            @if ($expiring->isNotEmpty())
                <div class="mt-5 border-t border-slate-200 pt-4 dark:border-slate-800">
                    <h4 class="text-xs text-slate-500 dark:text-slate-400">تاریخ انقضای اشتراک فروشگاه‌های Pro</h4>
                    <ul class="mt-2 flex flex-col gap-2 text-sm">
                        @foreach ($expiring as $storeOption)
                            <li class="flex flex-wrap items-center justify-between gap-2">
                                <a href="{{ route('admin.stores.show', $storeOption) }}" class="underline-offset-4 hover:underline">{{ $storeOption->name }}</a>
                                <span class="text-xs text-slate-500 dark:text-slate-400" dir="ltr">{{ $storeOption->pro_expires_at?->format('Y-m-d') }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h3 class="text-base font-semibold">ثبت پرداخت اشتراک Pro</h3>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">پرداخت واریزی بابت ارتقا به Pro را ثبت کنید تا در کارت درآمد اشتراک پلتفرم حساب شود.</p>

            <form method="POST" action="{{ route('admin.plans.payments.store') }}" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                @csrf
                <div class="sm:col-span-2">
                    <label for="payment-store" class="text-xs text-slate-500 dark:text-slate-400">فروشگاه</label>
                    <select
                        id="payment-store"
                        name="store_id"
                        required
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                        <option value="">انتخاب فروشگاه</option>
                        @foreach ($stores as $storeOption)
                            <option value="{{ $storeOption->id }}" @selected((int) old('store_id') === $storeOption->id)>{{ $storeOption->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="payment-amount" class="text-xs text-slate-500 dark:text-slate-400">مبلغ (تومان)</label>
                    <input
                        id="payment-amount"
                        name="amount"
                        type="number"
                        min="1"
                        required
                        dir="ltr"
                        value="{{ old('amount') }}"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                </div>
                <div>
                    <label for="payment-date" class="text-xs text-slate-500 dark:text-slate-400">تاریخ پرداخت</label>
                    <input
                        id="payment-date"
                        name="paid_at"
                        type="date"
                        dir="ltr"
                        value="{{ old('paid_at', now()->format('Y-m-d')) }}"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                </div>
                <div class="sm:col-span-2">
                    <label for="payment-coupon" class="text-xs text-slate-500 dark:text-slate-400">کد تخفیف (اختیاری)</label>
                    <input
                        id="payment-coupon"
                        name="coupon_code"
                        type="text"
                        dir="ltr"
                        maxlength="50"
                        value="{{ old('coupon_code') }}"
                        placeholder="WELCOME20"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm uppercase text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                    <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">مبلغ واردشده قبل از تخفیف است؛ مبلغ تخفیف و مبلغ نهایی به‌صورت خودکار محاسبه می‌شود.</p>
                    @error('coupon_code')
                        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="payment-note" class="text-xs text-slate-500 dark:text-slate-400">توضیح (اختیاری)</label>
                    <input
                        id="payment-note"
                        name="note"
                        type="text"
                        maxlength="255"
                        value="{{ old('note') }}"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                </div>
                <div class="sm:col-span-2">
                    <button
                        type="submit"
                        class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                    >
                        ثبت پرداخت
                    </button>
                </div>
            </form>

            @if ($payments->isNotEmpty())
                <div class="mt-5 overflow-x-auto border-t border-slate-200 pt-4 dark:border-slate-800">
                    <table class="min-w-full text-sm">
                        <thead class="text-right text-xs text-slate-500 dark:text-slate-400">
                            <tr>
                                <th class="py-2 font-medium">فروشگاه</th>
                                <th class="py-2 font-medium">مبلغ (تومان)</th>
                                <th class="py-2 font-medium">تخفیف (تومان)</th>
                                <th class="py-2 font-medium">کد تخفیف</th>
                                <th class="py-2 font-medium">تاریخ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            @foreach ($payments as $payment)
                                <tr>
                                    <td class="py-2">{{ $payment->store?->name ?? '—' }}</td>
                                    <td class="py-2 tabular-nums">{{ number_format((float) $payment->amount) }}</td>
                                    <td class="py-2 tabular-nums">{{ (float) $payment->discount_amount > 0 ? number_format((float) $payment->discount_amount) : '—' }}</td>
                                    <td class="py-2" dir="ltr">{{ $payment->coupon?->code ?? '—' }}</td>
                                    <td class="py-2 whitespace-nowrap">{{ $payment->paid_at?->format('Y-m-d') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h3 class="text-base font-semibold">کدهای تخفیف اشتراک Pro</h3>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">کد تخفیف با درصد مشخص، سقف استفاده و تاریخ انقضای اختیاری بسازید.</p>
        </header>

        <form method="POST" action="{{ route('admin.plans.coupons.store') }}" class="grid grid-cols-1 gap-3 border-b border-slate-200 p-5 sm:grid-cols-5 sm:items-end dark:border-slate-800">
            @csrf
            <div>
                <label for="coupon-code" class="text-xs text-slate-500 dark:text-slate-400">کد تخفیف</label>
                <input
                    id="coupon-code"
                    name="code"
                    type="text"
                    dir="ltr"
                    required
                    maxlength="50"
                    value="{{ old('code') }}"
                    placeholder="WELCOME20"
                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm uppercase text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                >
            </div>
            <div>
                <label for="coupon-percent" class="text-xs text-slate-500 dark:text-slate-400">درصد تخفیف</label>
                <input
                    id="coupon-percent"
                    name="percent"
                    type="number"
                    min="1"
                    max="100"
                    required
                    dir="ltr"
                    value="{{ old('percent') }}"
                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                >
            </div>
            <div>
                <label for="coupon-max-uses" class="text-xs text-slate-500 dark:text-slate-400">سقف استفاده</label>
                <input
                    id="coupon-max-uses"
                    name="max_uses"
                    type="number"
                    min="1"
                    dir="ltr"
                    value="{{ old('max_uses') }}"
                    placeholder="نامحدود"
                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                >
            </div>
            <div>
                <label for="coupon-expires" class="text-xs text-slate-500 dark:text-slate-400">تاریخ انقضا</label>
                <input
                    id="coupon-expires"
                    name="expires_at"
                    type="date"
                    dir="ltr"
                    value="{{ old('expires_at') }}"
                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                >
            </div>
            <div>
                <button
                    type="submit"
                    class="w-full rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                >
                    ثبت کد تخفیف
                </button>
            </div>
        </form>

        @if ($coupons->isEmpty())
            <p class="px-5 py-8 text-center text-sm text-slate-500 dark:text-slate-400">هنوز کد تخفیفی ثبت نشده است.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">کد</th>
                            <th scope="col" class="px-5 py-3 font-medium">درصد تخفیف</th>
                            <th scope="col" class="px-5 py-3 font-medium">استفاده</th>
                            <th scope="col" class="px-5 py-3 font-medium">انقضا</th>
                            <th scope="col" class="px-5 py-3 font-medium">وضعیت</th>
                            <th scope="col" class="px-5 py-3 text-left font-medium">عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($coupons as $coupon)
                            <tr>
                                <td class="px-5 py-3 font-medium" dir="ltr">{{ $coupon->code }}</td>
                                <td class="px-5 py-3 tabular-nums">{{ PersianDigits::of($coupon->percent) }}٪</td>
                                <td class="px-5 py-3 tabular-nums">
                                    {{ PersianDigits::of($coupon->used_count) }} / {{ $coupon->max_uses !== null ? PersianDigits::of($coupon->max_uses) : 'نامحدود' }}
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap">{{ $coupon->expires_at?->format('Y-m-d') ?? '—' }}</td>
                                <td class="px-5 py-3">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                        'bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-300' => $coupon->is_usable,
                                        'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' => ! $coupon->is_usable,
                                    ])>{{ $coupon->isActiveLabel() }}</span>
                                </td>
                                <td class="px-5 py-3 text-left">
                                    <form method="POST" action="{{ route('admin.plans.coupons.toggle', $coupon) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                                        >
                                            {{ $coupon->is_active ? 'غیرفعال کردن' : 'فعال کردن' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
