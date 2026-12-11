@extends('layouts.auth')

@section('title', 'بازیابی رمز عبور')

@section('heading', 'بازیابی رمز عبور')
@section('description', 'ایمیل حساب خود را وارد کنید تا لینک تعیین رمز عبور جدید برای شما ارسال شود.')

@section('form')
    @if (session('status'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300" role="status">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-5">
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

        <button
            type="submit"
            class="inline-flex w-full items-center justify-center rounded-lg bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:ring-2 focus:ring-slate-900/20 focus:outline-none dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
        >
            ارسال لینک بازیابی
        </button>
    </form>
@endsection

@section('alternate')
    رمز عبور را به یاد آوردید؟
    <a href="{{ route('login') }}" class="font-semibold text-slate-900 underline underline-offset-4 dark:text-white">بازگشت به ورود</a>
@endsection
