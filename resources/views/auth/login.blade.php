@extends('layouts.auth')

@section('title', 'ورود')

@section('heading', 'ورود به تراز بازار')
@section('description', 'برای مدیریت فروشگاه و حساب‌ها وارد حساب خود شوید.')

@section('form')
    <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-200">ایمیل</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="email"
                dir="ltr"
                class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-left text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-slate-400 dark:focus:ring-slate-400/20"
            >
            @error('email')
                <p class="mt-1.5 text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-200">رمز عبور</label>
            <div class="relative mt-1.5">
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pl-11 pr-3.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-slate-400 dark:focus:ring-slate-400/20"
                >
                <button
                    type="button"
                    data-password-toggle="password"
                    aria-label="نمایش رمز عبور"
                    class="absolute inset-y-0 left-1 flex items-center rounded-lg px-2 text-slate-400 transition hover:text-slate-700 dark:hover:text-slate-200"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2">
            <label for="remember" class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                <input
                    id="remember"
                    name="remember"
                    type="checkbox"
                    value="1"
                    class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-2 focus:ring-slate-900/20 focus:ring-offset-0 dark:border-slate-600 dark:bg-slate-950"
                >
                مرا به خاطر بسپار
            </label>

            <a href="{{ route('password.request') }}" class="text-sm text-slate-600 underline-offset-4 hover:text-slate-900 hover:underline dark:text-slate-300 dark:hover:text-white">
                رمز عبور را فراموش کرده‌اید؟
            </a>
        </div>

        <button
            type="submit"
            class="inline-flex w-full items-center justify-center rounded-lg bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:ring-2 focus:ring-slate-900/20 focus:outline-none dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
        >
            ورود به حساب
        </button>
    </form>
@endsection

@section('alternate')
    حساب کاربری ندارید؟
    <a href="{{ route('register') }}" class="font-semibold text-slate-900 underline underline-offset-4 dark:text-white">ثبت‌نام فروشنده</a>
    <span class="hidden sm:inline">·</span>
    <a href="{{ route('register.customer') }}" class="mt-2 block font-semibold text-slate-900 underline underline-offset-4 sm:mt-0 sm:inline dark:text-white">ثبت‌نام خریدار</a>
@endsection
