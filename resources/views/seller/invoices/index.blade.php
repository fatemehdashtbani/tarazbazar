@extends('layouts.seller')

@section('title', 'فاکتورهای فروش')

@section('content')
    <div class="mb-8 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">فاکتورهای فروش</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">سوابق ورود و خروج کالا در فروشگاه</p>
        </div>

        <a href="{{ route('seller.invoices.create') }}"
           class="rounded-lg bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-900">
            + ثبت فاکتور
        </a>
    </div>

    <form method="GET" action="{{ route('seller.invoices.index') }}"
          class="mb-6 flex flex-col gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200/70 sm:flex-row sm:items-center dark:bg-slate-900 dark:ring-slate-800">
        <div class="flex-1">
            <label for="invoices-search" class="sr-only">جستجوی فاکتور</label>
            <div class="relative">
                <input id="invoices-search" name="q" type="search" value="{{ $search }}" placeholder="جستجو با شماره فاکتور یا نام خریدار..."
                       class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2.5 pr-10 pl-3 text-sm text-slate-800 outline-none transition focus:border-slate-400 focus:bg-white dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:focus:bg-slate-700">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="pointer-events-none absolute inset-y-0 right-3 my-auto h-4 w-4 text-slate-400" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-3.5-3.5"/>
                </svg>
            </div>
        </div>

        <div class="sm:w-44">
            <label for="invoices-type" class="sr-only">نوع فاکتور</label>
            <select id="invoices-type" name="type"
                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:border-slate-400 focus:bg-white dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:focus:bg-slate-700">
                <option value="" @selected($type === '')>همه انواع</option>
                <option value="sell" @selected($type === 'sell')>فروش</option>
                <option value="buy" @selected($type === 'buy')>خرید</option>
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="rounded-lg bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-900">
                جستجو
            </button>

            @if ($search !== '' || $type !== '')
                <a href="{{ route('seller.invoices.index') }}"
                   class="rounded-lg px-3 py-2.5 text-sm text-slate-500 underline-offset-4 hover:text-slate-900 hover:underline dark:text-slate-400 dark:hover:text-white">
                    پاک کردن
                </a>
            @endif
        </div>
    </form>

    <section class="rounded-2xl bg-white dark:bg-slate-900 shadow-sm ring-1 ring-slate-200/70 dark:ring-slate-800">
        @if ($invoices->isEmpty())
            <p class="px-6 py-12 text-center text-sm text-slate-400 dark:text-slate-500">
                {{ $search !== '' || $type !== '' ? 'فاکتوری با این جستجو پیدا نشد.' : 'هنوز فاکتوری ثبت نشده است.' }}
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-xs text-slate-500 dark:text-slate-400">
                            <th class="px-6 py-4 text-right font-medium">شماره فاکتور</th>
                            <th class="px-6 py-4 text-right font-medium">نوع</th>
                            <th class="px-6 py-4 text-right font-medium">خریدار / تأمین‌کننده</th>
                            <th class="px-6 py-4 text-right font-medium">تعداد اقلام</th>
                            <th class="px-6 py-4 text-left font-medium">مبلغ کل (تومان)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoices as $invoice)
                            <tr class="border-t border-slate-100 dark:border-slate-800">
                                <td class="px-6 py-4">
                                    <a href="{{ route('seller.invoices.show', $invoice) }}" class="font-medium text-slate-700 dark:text-slate-200 hover:text-slate-900">
                                        #{{ $invoice->id }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <span @class([
                                        'rounded-full px-2.5 py-1 text-xs font-medium',
                                        'bg-emerald-50 text-emerald-700' => $invoice->type->value === 'sell',
                                        'bg-sky-50 text-sky-700' => $invoice->type->value !== 'sell',
                                    ])>
                                        {{ $invoice->type->label() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-600 dark:text-slate-300">{{ $invoice->customer_name ?? '—' }}</td>
                                <td class="px-6 py-4 text-slate-600 dark:text-slate-300">{{ $invoice->items_count }}</td>
                                <td class="px-6 py-4 text-left text-slate-700 dark:text-slate-200">{{ number_format((float) $invoice->total_amount) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 dark:border-slate-800 px-6 py-4">
                {{ $invoices->links() }}
            </div>
        @endif
    </section>
@endsection
