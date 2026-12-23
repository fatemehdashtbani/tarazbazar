@use('App\Support\JalaliDate')
@use('App\Support\PersianDigits')

@extends('layouts.admin')

@section('title', 'اعلان‌ها')
@section('page-heading', 'اعلان‌ها')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold tracking-tight">اعلان‌ها و پیگیری‌ها</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">تیکت‌های باز و طولانی‌شده، نظرات در انتظار بررسی و فروشگاه‌های Pro نزدیک به انقضای اشتراک.</p>
    </div>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="خلاصه اعلان‌ها">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">تیکت‌های باز</p>
            <p class="mt-2 text-3xl font-semibold tabular-nums">{{ PersianDigits::of($openTickets->count()) }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">تیکت‌های طولانی‌شده (بیش از {{ PersianDigits::of($staleTicketDays) }} روز)</p>
            <p class="mt-2 text-3xl font-semibold tabular-nums text-red-700 dark:text-red-300">{{ PersianDigits::of($staleTickets->count()) }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">فروشگاه‌های نزدیک انقضا ({{ PersianDigits::of($expiryWarningDays) }} روز)</p>
            <p class="mt-2 text-3xl font-semibold tabular-nums text-amber-700 dark:text-amber-300">{{ PersianDigits::of($expiringStores->count()) }}</p>
            @if ($expiredCount > 0)
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">از این تعداد {{ PersianDigits::of($expiredCount) }} فروشگاه منقضی شده است.</p>
            @endif
        </div>
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <header class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <div>
                <h3 class="text-base font-semibold">تیکت‌های باز و طولانی‌شده</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">تیکت‌های بدون پاسخ که بیش از {{ PersianDigits::of($staleTicketDays) }} روز باز مانده‌اند با برچسب «طولانی‌شده» مشخص شده‌اند.</p>
            </div>
            <a
                href="{{ route('admin.support-tickets.index') }}"
                class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
            >
                همه تیکت‌ها
            </a>
        </header>

        @if ($openTickets->isEmpty())
            <p class="px-5 py-8 text-center text-sm text-slate-500 dark:text-slate-400">تیکت بازی وجود ندارد.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">شماره</th>
                            <th scope="col" class="px-5 py-3 font-medium">فرستنده</th>
                            <th scope="col" class="px-5 py-3 font-medium">موضوع</th>
                            <th scope="col" class="px-5 py-3 font-medium">وضعیت</th>
                            <th scope="col" class="px-5 py-3 font-medium">تاریخ ارسال</th>
                            <th scope="col" class="px-5 py-3 text-left font-medium">عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($openTickets as $ticket)
                            @php $isStale = $staleTickets->contains('id', $ticket->id); @endphp
                            <tr>
                                <td class="px-5 py-3">#{{ $ticket->id }}</td>
                                <td class="px-5 py-3">
                                    <p class="font-medium">{{ $ticket->name }}</p>
                                    @if (filled($ticket->email))
                                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400" dir="ltr">{{ $ticket->email }}</p>
                                    @endif
                                </td>
                                <td class="max-w-sm px-5 py-3 font-medium">{{ $ticket->subject }}</td>
                                <td class="whitespace-nowrap px-5 py-3">
                                    <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-700 dark:bg-blue-500/10 dark:text-blue-300">{{ $ticket->status->label() }}</span>
                                    @if ($isStale)
                                        <span class="mt-1 block text-xs font-medium text-red-700 dark:text-red-300">طولانی‌شده — بدون پاسخ</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-3">{{ $ticket->created_at !== null ? JalaliDate::format($ticket->created_at, '{Y}/{m}/{d} {H}:{i}') : '—' }}</td>
                                <td class="px-5 py-3 text-left">
                                    <a
                                        href="{{ route('admin.support-tickets.show', $ticket) }}"
                                        class="inline-flex h-8 items-center justify-center whitespace-nowrap rounded-md border border-slate-300 px-3 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                                    >
                                        مشاهده و پاسخ
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <header class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <div>
                <h3 class="text-base font-semibold">نظرات در انتظار بررسی</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">نظرات مشتریان که هنوز تایید یا رد نشده‌اند.</p>
            </div>
            <a
                href="{{ route('admin.testimonials.index', ['status' => 'pending']) }}"
                class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
            >
                همه نظرات
            </a>
        </header>

        @if ($pendingTestimonials->isEmpty())
            <p class="px-5 py-8 text-center text-sm text-slate-500 dark:text-slate-400">نظری در انتظار بررسی وجود ندارد.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">نویسنده</th>
                            <th scope="col" class="px-5 py-3 font-medium">امتیاز</th>
                            <th scope="col" class="px-5 py-3 font-medium">متن نظر</th>
                            <th scope="col" class="px-5 py-3 font-medium">تاریخ ثبت</th>
                            <th scope="col" class="px-5 py-3 text-left font-medium">عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($pendingTestimonials as $testimonial)
                            <tr class="align-top">
                                <td class="px-5 py-3 font-medium">{{ $testimonial->author_name }}</td>
                                <td class="whitespace-nowrap px-5 py-3">{{ PersianDigits::of($testimonial->rating) }} از ۵</td>
                                <td class="max-w-md px-5 py-3 leading-7 text-slate-600 dark:text-slate-300">{{ $testimonial->body }}</td>
                                <td class="whitespace-nowrap px-5 py-3">{{ $testimonial->created_at !== null ? JalaliDate::format($testimonial->created_at, '{Y}/{m}/{d} {H}:{i}') : '—' }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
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
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <header class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <div>
                <h3 class="text-base font-semibold">فروشگاه‌های نزدیک انقضای اشتراک</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">فروشگاه‌های Pro که اشتراکشان در {{ PersianDigits::of($expiryWarningDays) }} روز آینده تمام می‌شود یا تمام شده است.</p>
            </div>
            <a
                href="{{ route('admin.plans.index') }}"
                class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
            >
                مدیریت پلن‌ها
            </a>
        </header>

        @if ($expiringStores->isEmpty())
            <p class="px-5 py-8 text-center text-sm text-slate-500 dark:text-slate-400">فروشگاه نزدیک به انقضا وجود ندارد.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">فروشگاه</th>
                            <th scope="col" class="px-5 py-3 font-medium">تاریخ انقضا</th>
                            <th scope="col" class="px-5 py-3 font-medium">وضعیت</th>
                            <th scope="col" class="px-5 py-3 text-left font-medium">عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($expiringStores as $item)
                            <tr>
                                <td class="px-5 py-3 font-medium">
                                    <a href="{{ route('admin.stores.show', $item['store']) }}" class="underline-offset-4 hover:underline">{{ $item['store']->name }}</a>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3">{{ $item['store']->pro_expires_at !== null ? JalaliDate::format($item['store']->pro_expires_at, '{Y}/{m}/{d}') : '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-3">
                                    @if ($item['expired'])
                                        <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-700 dark:bg-red-500/10 dark:text-red-300">منقضی شده</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">
                                            {{ PersianDigits::of($item['days_left']) }} روز مانده
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-left">
                                    <a
                                        href="{{ route('admin.stores.show', $item['store']) }}"
                                        class="inline-flex h-8 items-center justify-center whitespace-nowrap rounded-md border border-slate-300 px-3 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                                    >
                                        جزئیات فروشگاه
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
