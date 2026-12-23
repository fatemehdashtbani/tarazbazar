@use('App\Support\JalaliDate')
@use('App\Support\PersianDigits')

@extends('layouts.admin')

@section('title', 'سلامت سیستم')
@section('page-heading', 'سلامت سیستم')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold tracking-tight">سلامت سیستم و ابزارهای عملیاتی</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">وضعیت دیتابیس، فضای ذخیره‌سازی تصاویر، بکاپ و ابزارهای سریع نگهداری.</p>
    </div>

    <section class="grid grid-cols-1 gap-4 md:grid-cols-3" aria-label="وضعیت سیستم">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">نسخه فعلی نرم‌افزار</p>
            <p class="mt-2 text-3xl font-semibold" dir="ltr">v{{ $version }}</p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">تراز بازار</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">اتصال به دیتابیس</p>
            <p class="mt-2 flex items-center gap-2 text-2xl font-semibold">
                <span @class([
                    'inline-block h-2.5 w-2.5 rounded-full',
                    'bg-green-500' => $database['connected'],
                    'bg-red-500' => ! $database['connected'],
                ])></span>
                {{ $database['connected'] ? 'متصل' : 'قطع' }}
            </p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                {{ $database['label'] }}
                @if (filled($database['name']))
                    — <span dir="ltr">{{ $database['name'] }}</span>
                @endif
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">فضای ذخیره‌سازی تصاویر محصولات</p>
            <p class="mt-2 text-2xl font-semibold">{{ $storage['human'] }}</p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                {{ PersianDigits::of($storage['files']) }} فایل در storage/app/public
            </p>
        </div>
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <h3 class="text-base font-semibold">ابزارهای سریع</h3>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">پاک کردن کش برنامه یا ساخت بکاپ از دیتابیس و تصاویر محصولات.</p>

        <div class="mt-4 flex flex-wrap gap-3">
            <form method="POST" action="{{ route('admin.system.cache-clear') }}">
                @csrf
                <button
                    type="submit"
                    class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                >
                    پاک کردن کش (optimize:clear)
                </button>
            </form>

            <form method="POST" action="{{ route('admin.system.backup') }}">
                @csrf
                <button
                    type="submit"
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    اجرای بکاپ
                </button>
            </form>
        </div>
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h3 class="text-base font-semibold">بکاپ‌های اخیر</h3>
        </header>

        @if (count($backups) === 0)
            <p class="px-5 py-8 text-center text-sm text-slate-500 dark:text-slate-400">هنوز بکاپی ساخته نشده است.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">نام فایل</th>
                            <th scope="col" class="px-5 py-3 font-medium">حجم</th>
                            <th scope="col" class="px-5 py-3 font-medium">تاریخ ساخت</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($backups as $backup)
                            <tr>
                                <td class="px-5 py-3 font-medium" dir="ltr">{{ $backup['name'] }}</td>
                                <td class="px-5 py-3 tabular-nums">{{ PersianDigits::of(number_format($backup['bytes'])) }} بایت</td>
                                <td class="px-5 py-3 whitespace-nowrap">{{ JalaliDate::format(\Illuminate\Support\Carbon::createFromTimestamp($backup['created_at']), '{Y}/{m}/{d} {H}:{i}') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
