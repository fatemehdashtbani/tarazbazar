@use('App\Enums\UserRole')
@use('App\Support\JalaliDate')

@extends('layouts.admin')

@section('title', 'گزارش رویدادها')
@section('page-heading', 'گزارش رویدادها')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold tracking-tight">گزارش رویدادها</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
            چه کسی و چه زمانی فروشگاه را تعلیق کرد، چه کسی پلن را از رایگان به ویژه تغییر داد و چه تلاش‌های ناموفق ورود یا دسترسی غیرمجاز ثبت شده است.
        </p>
    </div>

    @php
        $tabs = ['all' => 'همه رویدادها'] + $types;
    @endphp

    <form
        method="GET"
        action="{{ route('admin.audit-logs.index') }}"
        class="mb-4 flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center dark:border-slate-800 dark:bg-slate-900"
    >
        @if ($type !== 'all')
            <input type="hidden" name="type" value="{{ $type }}">
        @endif
        <div class="flex-1">
            <label for="audit-search" class="sr-only">جستجوی رویداد</label>
            <input
                id="audit-search"
                name="q"
                type="search"
                value="{{ $search }}"
                placeholder="جستجو بر اساس نام انجام‌دهنده، ایمیل، نام فروشگاه یا نوع رویداد..."
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
            >
        </div>
        <div class="sm:w-44">
            <label for="audit-from" class="sr-only">از تاریخ (شمسی)</label>
            <input
                id="audit-from"
                name="from"
                type="text"
                dir="ltr"
                value="{{ $from }}"
                placeholder="از تاریخ ۱۴۰۵/۱۰/۱۰"
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
            >
        </div>
        <div class="sm:w-44">
            <label for="audit-to" class="sr-only">تا تاریخ (شمسی)</label>
            <input
                id="audit-to"
                name="to"
                type="text"
                dir="ltr"
                value="{{ $to }}"
                placeholder="تا تاریخ ۱۴۰۵/۱۰/۱۰"
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
            >
        </div>
        <div class="flex items-center gap-2">
            <button
                type="submit"
                class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
            >
                جستجو
            </button>
            @if ($search !== '' || $from !== '' || $to !== '')
                <a
                    href="{{ route('admin.audit-logs.index', $type === 'all' ? [] : ['type' => $type]) }}"
                    class="px-2 py-2 text-sm text-slate-500 underline-offset-4 hover:text-slate-900 hover:underline dark:text-slate-400 dark:hover:text-white"
                >
                    پاک کردن
                </a>
            @endif
        </div>
    </form>

    <div class="mb-4 flex flex-wrap items-center gap-2">
        @foreach ($tabs as $key => $label)
            <a
                href="{{ route('admin.audit-logs.index', array_filter(['type' => $key === 'all' ? '' : $key, 'q' => $search, 'from' => $from, 'to' => $to])) }}"
                @class([
                    'rounded-lg border px-3 py-1.5 text-sm transition',
                    'border-slate-900 bg-slate-900 font-medium text-white dark:border-slate-100 dark:bg-slate-100 dark:text-slate-900' => $type === $key,
                    'border-slate-300 text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800' => $type !== $key,
                ])
            >
                {{ $label }}
            </a>
        @endforeach
    </div>

    <section class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        @if ($logs->isEmpty())
            <p class="px-5 py-10 text-center text-sm text-slate-500 dark:text-slate-400">رویدادی ثبت نشده است.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">زمان</th>
                            <th scope="col" class="px-5 py-3 font-medium">انجام‌دهنده</th>
                            <th scope="col" class="px-5 py-3 font-medium">رویداد</th>
                            <th scope="col" class="px-5 py-3 font-medium">فروشگاه</th>
                            <th scope="col" class="px-5 py-3 font-medium">جزئیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($logs as $log)
                            <tr class="align-top">
                                <td class="whitespace-nowrap px-5 py-3">{{ $log->created_at !== null ? JalaliDate::format($log->created_at, '{Y}/{m}/{d} {H}:{i}') : '—' }}</td>
                                <td class="px-5 py-3">
                                    @if ($log->actor !== null)
                                        <p class="font-medium">{{ $log->actor->name }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400" dir="ltr">{{ $log->actor->email }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                            {{ match ($log->actor->role) {
                                                UserRole::Admin => 'مدیر پلتفرم',
                                                UserRole::Seller => 'فروشنده',
                                                UserRole::Customer => 'مشتری',
                                            } }}
                                        </p>
                                    @else
                                        <span class="text-slate-500 dark:text-slate-400">سیستم / مهمان</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 font-medium">{{ $log->actionLabel() }}</td>
                                <td class="px-5 py-3">
                                    @if ($log->store !== null)
                                        <a href="{{ route('admin.stores.show', $log->store) }}" class="underline-offset-4 hover:underline">{{ $log->store->name }}</a>
                                    @else
                                        {{ $log->meta['store_name'] ?? '—' }}
                                    @endif
                                </td>
                                <td class="max-w-md px-5 py-3 leading-6">{{ $log->details() !== '' ? $log->details() : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 px-5 py-4 dark:border-slate-800">
                {{ $logs->links() }}
            </div>
        @endif
    </section>
@endsection
