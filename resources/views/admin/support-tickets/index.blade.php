@use('App\Enums\SupportTicketStatus')
@use('App\Support\JalaliDate')
@use('App\Support\PersianDigits')

@extends('layouts.admin')

@section('title', 'تیکت‌های پشتیبانی')
@section('page-heading', 'تیکت‌های پشتیبانی')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold tracking-tight">صندوق تیکت‌های پشتیبانی</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">پیام‌های ارسال‌شده از فرم صفحه پشتیبانی را ببینید، وضعیت آن‌ها را عوض کنید و پاسخ دهید.</p>
    </div>

    @php
        $tabs = [
            'all' => ['label' => 'همه', 'status' => ''],
            'open' => ['label' => SupportTicketStatus::Open->label(), 'status' => SupportTicketStatus::Open->value],
            'in_review' => ['label' => SupportTicketStatus::InReview->label(), 'status' => SupportTicketStatus::InReview->value],
            'closed' => ['label' => SupportTicketStatus::Closed->label(), 'status' => SupportTicketStatus::Closed->value],
        ];
    @endphp

    <form
        method="GET"
        action="{{ route('admin.support-tickets.index') }}"
        class="mb-4 flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center dark:border-slate-800 dark:bg-slate-900"
    >
        @if ($status !== '')
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <div class="flex-1">
            <label for="tickets-search" class="sr-only">جستجوی تیکت</label>
            <input
                id="tickets-search"
                name="q"
                type="search"
                value="{{ $search }}"
                placeholder="جستجو بر اساس نام، ایمیل، شماره، موضوع یا کد پیگیری..."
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
            <a
                href="{{ route('admin.support-tickets.export', array_filter(['status' => $status, 'q' => $search])) }}"
                class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
            >
                خروجی Excel (CSV)
            </a>
        </div>
    </form>

    <div class="mb-4 flex flex-wrap items-center gap-2">
        @foreach ($tabs as $key => $tab)
            <a
                href="{{ route('admin.support-tickets.index', array_filter(['status' => $tab['status'], 'q' => $search])) }}"
                @class([
                    'inline-flex items-center gap-2 rounded-lg border px-3 py-1.5 text-sm transition',
                    'border-slate-900 bg-slate-900 font-medium text-white dark:border-slate-100 dark:bg-slate-100 dark:text-slate-900' => $status === $tab['status'],
                    'border-slate-300 text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800' => $status !== $tab['status'],
                ])
            >
                {{ $tab['label'] }}
                <span class="rounded-full bg-white/20 px-2 py-0.5 text-xs tabular-nums">{{ PersianDigits::of($counts[$key]) }}</span>
            </a>
        @endforeach
    </div>

    <section class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        @if ($tickets->isEmpty())
            <p class="px-5 py-10 text-center text-sm text-slate-500 dark:text-slate-400">تیکتی در این وضعیت وجود ندارد.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">شماره</th>
                            <th scope="col" class="px-5 py-3 font-medium">کد پیگیری</th>
                            <th scope="col" class="px-5 py-3 font-medium">فرستنده</th>
                            <th scope="col" class="px-5 py-3 font-medium">موضوع</th>
                            <th scope="col" class="px-5 py-3 font-medium">وضعیت</th>
                            <th scope="col" class="px-5 py-3 font-medium">تاریخ ارسال</th>
                            <th scope="col" class="px-5 py-3 text-left font-medium">عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($tickets as $ticket)
                            <tr class="align-top">
                                <td class="px-5 py-4">#{{ $ticket->id }}</td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="font-mono text-xs" dir="ltr">{{ $ticket->tracking_code ?? '—' }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-medium">{{ $ticket->name }}</p>
                                    @if (filled($ticket->email))
                                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400" dir="ltr">{{ $ticket->email }}</p>
                                    @endif
                                    @if (filled($ticket->phone))
                                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400" dir="ltr">{{ $ticket->phone }}</p>
                                    @endif
                                </td>
                                <td class="max-w-sm px-5 py-4">
                                    <p class="font-medium">{{ $ticket->subject }}</p>
                                    <p class="mt-1 line-clamp-2 text-xs leading-6 text-slate-500 dark:text-slate-400">{{ $ticket->message }}</p>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                        'bg-blue-100 text-blue-700 dark:bg-blue-500/10 dark:text-blue-300' => $ticket->status === SupportTicketStatus::Open,
                                        'bg-amber-100 text-amber-800 dark:bg-amber-500/10 dark:text-amber-300' => $ticket->status === SupportTicketStatus::InReview,
                                        'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' => $ticket->status === SupportTicketStatus::Closed,
                                    ])>{{ $ticket->status->label() }}</span>
                                    @if (filled($ticket->reply))
                                        <span class="mt-1 block text-xs text-green-700 dark:text-green-400">پاسخ داده شده</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">{{ $ticket->created_at !== null ? JalaliDate::format($ticket->created_at, '{Y}/{m}/{d} {H}:{i}') : '—' }}</td>
                                <td class="px-5 py-4 text-left">
                                    <a
                                        href="{{ route('admin.support-tickets.show', $ticket) }}"
                                        class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                                    >
                                        مشاهده و پاسخ
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 px-5 py-4 dark:border-slate-800">
                {{ $tickets->links() }}
            </div>
        @endif
    </section>
@endsection
