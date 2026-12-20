@extends('layouts.home')

@section('title', 'تغییر رمز عبور')
@section('page-heading', 'تغییر رمز عبور')

@section('navigation')
    @include('layouts.partials.public-navigation', ['active' => ''])
@endsection

@section('content')
    <div class="mx-auto w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">تغییر رمز عبور</h2>

        @if ($user?->mustChangePassword())
            <p class="mt-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300">
                مدیر پلتفرم از شما خواسته است رمز عبور خود را تغییر دهید. برای ادامه، رمز جدید را ثبت کنید.
            </p>
        @else
            <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">رمز عبور فعلی و رمز عبور جدید خود را وارد کنید.</p>
        @endif

        <form method="POST" action="{{ route('password.change.update') }}" class="mt-5 flex flex-col gap-4">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-1">
                <label for="current_password" class="text-sm font-medium text-slate-700 dark:text-slate-200">رمز عبور فعلی</label>
                <input
                    id="current_password"
                    name="current_password"
                    type="password"
                    autocomplete="current-password"
                    required
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-500 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
                >
            </div>

            <div class="flex flex-col gap-1">
                <label for="password" class="text-sm font-medium text-slate-700 dark:text-slate-200">رمز عبور جدید</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    required
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-500 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
                >
            </div>

            <div class="flex flex-col gap-1">
                <label for="password_confirmation" class="text-sm font-medium text-slate-700 dark:text-slate-200">تکرار رمز عبور جدید</label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    required
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-500 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
                >
            </div>

            <button
                type="submit"
                class="self-start rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
            >
                ذخیره رمز جدید
            </button>
        </form>
    </div>
@endsection
