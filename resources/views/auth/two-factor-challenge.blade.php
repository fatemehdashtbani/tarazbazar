@extends('layouts.auth')

@section('title', 'ورود دومرحله‌ای')

@section('heading', 'ورود دومرحله‌ای')
@section('description', 'رمز عبور شما درست بود. کد ۶ رقمی برنامه احراز هویت یا یکی از کدهای بازیابی خود را وارد کنید.')

@section('form')
    <form method="POST" action="{{ route('two-factor.challenge.verify') }}" class="flex flex-col gap-5">
        @csrf

        <div>
            <label for="code" class="block text-sm font-medium text-slate-700 dark:text-slate-200">کد ورود دومرحله‌ای</label>
            <input
                id="code"
                name="code"
                type="text"
                value=""
                required
                autofocus
                autocomplete="one-time-code"
                dir="ltr"
                maxlength="50"
                placeholder="123456 یا ABCD-EFGH"
                class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-center text-lg tracking-widest text-slate-900 shadow-sm transition placeholder:text-sm placeholder:tracking-normal placeholder:text-slate-400 focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-slate-400 dark:focus:ring-slate-400/20"
            >
            <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                کد ۶ رقمی برنامه احراز هویت را وارد کنید. اگر به برنامه دسترسی ندارید، یکی از کدهای بازیابی را وارد کنید.
            </p>
            @error('code')
                <p class="mt-1.5 text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="inline-flex w-full items-center justify-center rounded-lg bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:ring-2 focus:ring-slate-900/20 focus:outline-none dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
        >
            تایید و ورود
        </button>
    </form>
@endsection

@section('alternate')
    <a href="{{ route('login') }}" class="font-semibold text-slate-900 underline underline-offset-4 dark:text-white">بازگشت به صفحه ورود</a>
@endsection
