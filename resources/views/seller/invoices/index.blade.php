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

    <section class="rounded-2xl bg-white dark:bg-slate-900 shadow-sm ring-1 ring-slate-200/70 dark:ring-slate-800">
        @if ($invoices->isEmpty())
            <p class="px-6 py-12 text-center text-sm text-slate-400 dark:text-slate-500">هنوز فاکتوری ثبت نشده است.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-xs text-slate-500 dark:text-slate-400">
                            <th class="px-6 py-4 text-right font-medium">شماره فاکتور</th>
                            <th class="px-6 py-4 text-right font-medium">نوع</th>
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
                                <td class="px-6 py-4 text-slate-600 dark:text-slate-300">{{ $invoice->items_count }}</td>
                                <td class="px-6 py-4 text-left text-slate-700 dark:text-slate-200">{{ number_format((float) $invoice->total_amount, 2) }}</td>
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
