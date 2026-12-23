@use('App\Support\JalaliDate')
@use('App\Support\PersianDigits')

@extends('layouts.admin')

@section('title', 'نظرات مشتریان')
@section('page-heading', 'نظرات مشتریان')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold tracking-tight">صف بررسی نظرات</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">نظرات جدید مشتریان را تایید یا رد کنید. فقط نظرات تاییدشده در صفحه اصلی نمایش داده می‌شوند.</p>
    </div>

    @php
        $tabs = [
            'all' => 'همه',
            'pending' => 'در انتظار بررسی',
            'approved' => 'تایید شده',
            'rejected' => 'رد شده',
        ];
    @endphp

    <form
        method="GET"
        action="{{ route('admin.testimonials.index') }}"
        class="mb-4 flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center dark:border-slate-800 dark:bg-slate-900"
    >
        @if ($status !== 'all')
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <div class="flex-1">
            <label for="testimonials-search" class="sr-only">جستجوی نظر</label>
            <input
                id="testimonials-search"
                name="q"
                type="search"
                value="{{ $search }}"
                placeholder="جستجو بر اساس نام نویسنده یا متن نظر..."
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
            @if ($search !== '')
                <a
                    href="{{ route('admin.testimonials.index', $status === 'all' ? [] : ['status' => $status]) }}"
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
                href="{{ route('admin.testimonials.index', array_filter(['status' => $key === 'all' ? '' : $key, 'q' => $search])) }}"
                @class([
                    'inline-flex items-center gap-2 rounded-lg border px-3 py-1.5 text-sm transition',
                    'border-slate-900 bg-slate-900 font-medium text-white dark:border-slate-100 dark:bg-slate-100 dark:text-slate-900' => $status === $key,
                    'border-slate-300 text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800' => $status !== $key,
                ])
            >
                {{ $label }}
                <span class="rounded-full bg-white/20 px-2 py-0.5 text-xs tabular-nums">{{ PersianDigits::of($counts[$key]) }}</span>
            </a>
        @endforeach
    </div>

    <section class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        @if ($testimonials->isEmpty())
            <p class="px-5 py-10 text-center text-sm text-slate-500 dark:text-slate-400">نظری با این فیلتر پیدا نشد.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">نویسنده</th>
                            <th scope="col" class="px-5 py-3 font-medium">امتیاز</th>
                            <th scope="col" class="px-5 py-3 font-medium">متن نظر</th>
                            <th scope="col" class="px-5 py-3 font-medium">وضعیت</th>
                            <th scope="col" class="px-5 py-3 font-medium">تاریخ ثبت</th>
                            <th scope="col" class="px-5 py-3 text-left font-medium">عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($testimonials as $testimonial)
                            <tr class="align-top">
                                <td class="px-5 py-4">
                                    <p class="font-medium">{{ $testimonial->author_name }}</p>
                                    @if (filled($testimonial->author_title))
                                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ $testimonial->author_title }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">{{ PersianDigits::of($testimonial->rating) }} از ۵</td>
                                <td class="max-w-md px-5 py-4 leading-7 text-slate-600 dark:text-slate-300">{{ $testimonial->body }}</td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                        'bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-300' => $testimonial->is_approved,
                                        'bg-red-100 text-red-700 dark:bg-red-500/10 dark:text-red-300' => ! $testimonial->is_approved && $testimonial->rejected_at !== null,
                                        'bg-amber-100 text-amber-800 dark:bg-amber-500/10 dark:text-amber-300' => $testimonial->isPending(),
                                    ])>{{ $testimonial->statusLabel() }}</span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">{{ $testimonial->created_at !== null ? JalaliDate::format($testimonial->created_at, '{Y}/{m}/{d} {H}:{i}') : '—' }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        @if (! $testimonial->is_approved)
                                            <form method="POST" action="{{ route('admin.testimonials.approve', $testimonial) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="rounded-md border border-green-300 px-3 py-1.5 text-xs font-medium text-green-700 transition hover:bg-green-50 dark:border-green-500/40 dark:text-green-300 dark:hover:bg-green-500/10"
                                                >
                                                    تایید
                                                </button>
                                            </form>
                                        @endif

                                        @if ($testimonial->rejected_at === null)
                                            <form method="POST" action="{{ route('admin.testimonials.reject', $testimonial) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="rounded-md border border-red-300 px-3 py-1.5 text-xs font-medium text-red-700 transition hover:bg-red-50 dark:border-red-500/40 dark:text-red-300 dark:hover:bg-red-500/10"
                                                >
                                                    رد
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 px-5 py-4 dark:border-slate-800">
                {{ $testimonials->links() }}
            </div>
        @endif
    </section>
@endsection
