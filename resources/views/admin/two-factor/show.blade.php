@extends('layouts.admin')

@section('title', 'ورود دومرحله‌ای')
@section('page-heading', 'ورود دومرحله‌ای')

@section('content')
    <div class="mb-6">
        <a
            href="{{ route('admin.profile.show') }}"
            class="text-sm text-slate-500 underline-offset-4 hover:text-slate-900 hover:underline dark:text-slate-400 dark:hover:text-white"
        >
            بازگشت به پروفایل من
        </a>
        <h2 class="mt-2 text-2xl font-bold tracking-tight">ورود دومرحله‌ای (2FA)</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
            با فعال کردن این قابلیت، بعد از وارد کردن رمز عبور باید کد ۶ رقمی برنامه احراز هویت را هم وارد کنید.
        </p>
    </div>

    @if ($recoveryCodes !== [])
        <section class="mb-6 rounded-xl border border-amber-300 bg-amber-50 p-5 text-sm text-amber-900 dark:border-amber-500/40 dark:bg-amber-500/10 dark:text-amber-100">
            <h3 class="text-base font-semibold">کدهای بازیابی شما</h3>
            <p class="mt-1 leading-7">
                این کدها فقط همین یک بار نمایش داده می‌شوند. هر کدام را در جای امن نگه دارید. اگر به برنامه احراز هویت دسترسی نداشتید، با هر کد یک بار می‌توانید وارد شوید.
            </p>
            <ul class="mt-3 grid grid-cols-2 gap-2 font-mono text-sm sm:grid-cols-4" dir="ltr">
                @foreach ($recoveryCodes as $recoveryCode)
                    <li class="rounded-lg bg-white/70 px-3 py-2 text-center dark:bg-slate-900/50">{{ $recoveryCode }}</li>
                @endforeach
            </ul>
        </section>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h3 class="text-base font-semibold">وضعیت فعلی</h3>
            <p class="mt-3 text-sm">
                ورود دومرحله‌ای:
                @if ($enabled)
                    <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-700 dark:bg-green-500/10 dark:text-green-300">فعال</span>
                @elseif ($pending)
                    <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">در انتظار تایید کد</span>
                @else
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300">غیرفعال</span>
                @endif
            </p>

            @if ($enabled)
                <p class="mt-4 text-sm leading-7 text-slate-600 dark:text-slate-300">
                    برای ورود به پنل، بعد از رمز عبور کد ۶ رقمی برنامه احراز هویت یا یکی از کدهای بازیابی را وارد می‌کنید.
                </p>
            @else
                <p class="mt-4 text-sm leading-7 text-slate-600 dark:text-slate-300">
                    توصیه می‌شود ورود دومرحله‌ای را فعال کنید تا امنیت حساب مدیر بیشتر شود.
                </p>
            @endif
        </section>

        @if ($enabled)
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h3 class="text-base font-semibold">غیرفعال کردن ورود دومرحله‌ای</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">برای غیرفعال کردن، رمز عبور فعلی حساب خود را وارد کنید.</p>

                <form method="POST" action="{{ route('admin.two-factor.disable') }}" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
                    @csrf
                    <div class="flex-1">
                        <label for="two-factor-disable-password" class="text-xs text-slate-500 dark:text-slate-400">رمز عبور فعلی</label>
                        <input
                            id="two-factor-disable-password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                        >
                    </div>
                    <button
                        type="submit"
                        class="rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-700 transition hover:bg-red-50 dark:border-red-500/40 dark:text-red-300 dark:hover:bg-red-500/10"
                    >
                        غیرفعال کردن
                    </button>
                </form>
            </section>
        @elseif ($pending)
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h3 class="text-base font-semibold">راه‌اندازی برنامه احراز هویت</h3>
                <ol class="mt-3 flex list-decimal flex-col gap-2 pr-5 text-sm leading-7 text-slate-600 dark:text-slate-300">
                    <li>یک برنامه احراز هویت مانند Google Authenticator یا Microsoft Authenticator نصب کنید.</li>
                    <li>کلید زیر را در برنامه به صورت دستی وارد کنید (یا نشانی otpauth را اضافه کنید).</li>
                    <li>کد ۶ رقمی برنامه را برای تایید وارد کنید.</li>
                </ol>

                <div class="mt-4">
                    <p class="text-xs text-slate-500 dark:text-slate-400">کلید مخفی (Secret)</p>
                    <p class="mt-1.5 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 font-mono text-sm tracking-widest dark:border-slate-700 dark:bg-slate-950/40" dir="ltr">{{ $secret }}</p>
                </div>

                <div class="mt-3">
                    <p class="text-xs text-slate-500 dark:text-slate-400">نشانی otpauth</p>
                    <p class="mt-1.5 break-all rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 font-mono text-[11px] text-slate-600 dark:border-slate-700 dark:bg-slate-950/40 dark:text-slate-300" dir="ltr">{{ $otpauthUrl }}</p>
                </div>

                <form method="POST" action="{{ route('admin.two-factor.confirm') }}" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
                    @csrf
                    <div class="sm:w-52">
                        <label for="two-factor-code" class="text-xs text-slate-500 dark:text-slate-400">کد ۶ رقمی برنامه</label>
                        <input
                            id="two-factor-code"
                            name="code"
                            type="text"
                            dir="ltr"
                            inputmode="numeric"
                            maxlength="6"
                            autocomplete="one-time-code"
                            required
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-center text-lg tracking-widest text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                        >
                    </div>
                    <button
                        type="submit"
                        class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                    >
                        تایید و فعال‌سازی
                    </button>
                </form>
            </section>
        @else
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h3 class="text-base font-semibold">فعال‌سازی</h3>
                <p class="mt-1 text-sm leading-7 text-slate-600 dark:text-slate-300">
                    پس از زدن دکمه زیر، کلید مخفی و دستور راه‌اندازی نمایش داده می‌شود.
                </p>
                <form method="POST" action="{{ route('admin.two-factor.enable') }}" class="mt-4">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                    >
                        فعال‌سازی ورود دومرحله‌ای
                    </button>
                </form>
            </section>
        @endif
    </div>
@endsection
