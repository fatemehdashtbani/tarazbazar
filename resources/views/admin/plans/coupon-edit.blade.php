@use('App\Support\JalaliDate')

@extends('layouts.admin')

@section('title', 'ویرایش کد تخفیف')
@section('page-heading', 'ویرایش کد تخفیف')

@section('content')
    <div class="mb-6">
        <a
            href="{{ route('admin.plans.index') }}"
            class="text-sm text-slate-500 underline-offset-4 hover:text-slate-900 hover:underline dark:text-slate-400 dark:hover:text-white"
        >
            بازگشت به مدیریت پلن‌ها
        </a>
        <h2 class="mt-2 text-2xl font-bold tracking-tight">ویرایش کد تخفیف <span dir="ltr">{{ $coupon->code }}</span></h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">مشخصات کد تخفیف را تغییر دهید یا آن را حذف کنید.</p>
    </div>

    @php
        $expiresValue = old('expires_at', $coupon->expires_at !== null ? JalaliDate::format($coupon->expires_at, '{Y}/{m}/{d}') : '');
    @endphp

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h3 class="text-base font-semibold">اطلاعات کد تخفیف</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">استفاده‌شده: {{ $coupon->used_count }} بار — وضعیت: {{ $coupon->isActiveLabel() }}</p>
            </header>

            <form method="POST" action="{{ route('admin.plans.coupons.update', $coupon) }}" class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2">
                @csrf
                @method('PUT')

                <div class="sm:col-span-2">
                    <label for="coupon-code" class="text-xs text-slate-500 dark:text-slate-400">کد تخفیف</label>
                    <input
                        id="coupon-code"
                        name="code"
                        type="text"
                        dir="ltr"
                        required
                        maxlength="50"
                        value="{{ old('code', $coupon->code) }}"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm uppercase text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                    @error('code')
                        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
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
                        value="{{ old('percent', $coupon->percent) }}"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                    @error('percent')
                        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="coupon-max-uses" class="text-xs text-slate-500 dark:text-slate-400">سقف استفاده</label>
                    <input
                        id="coupon-max-uses"
                        name="max_uses"
                        type="number"
                        min="1"
                        dir="ltr"
                        value="{{ old('max_uses', $coupon->max_uses) }}"
                        placeholder="نامحدود"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                    @error('max_uses')
                        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="coupon-expires" class="text-xs text-slate-500 dark:text-slate-400">تاریخ انقضا (شمسی)</label>
                    <input
                        id="coupon-expires"
                        name="expires_at"
                        type="text"
                        dir="ltr"
                        value="{{ $expiresValue }}"
                        placeholder="۱۴۰۵/۱۰/۱۰"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                    <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">خالی گذاشتن این خانه یعنی بدون تاریخ انقضا. تاریخ شمسی یا میلادی پذیرفته می‌شود.</p>
                    @error('expires_at')
                        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <button
                        type="submit"
                        class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                    >
                        ذخیره تغییرات
                    </button>
                </div>
            </form>
        </section>

        <section class="h-fit rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h3 class="text-base font-semibold">حذف کد تخفیف</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">با حذف کد، دیگر در پرداخت‌های جدید قابل استفاده نیست. پرداخت‌های قبلی و مبلغ تخفیف آن‌ها حفظ می‌ماند.</p>
            </header>
            <div class="p-5">
                <form
                    method="POST"
                    action="{{ route('admin.plans.coupons.destroy', $coupon) }}"
                    onsubmit="return confirm('کد تخفیف «{{ $coupon->code }}» حذف شود؟')"
                >
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-700 transition hover:bg-red-50 dark:border-red-500/40 dark:text-red-300 dark:hover:bg-red-500/10"
                    >
                        حذف کد تخفیف
                    </button>
                </form>
            </div>
        </section>
    </div>
@endsection
