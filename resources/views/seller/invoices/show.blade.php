@extends('layouts.seller')

@section('title', 'فاکتور #'.$invoice->id)

@section('content')
    <div class="mb-8 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">فاکتور #{{ $invoice->id }}</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $invoice->type->label() }}</p>
        </div>

        <span class="rounded-full bg-white dark:bg-slate-900 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 shadow-sm ring-1 ring-slate-200 dark:ring-slate-800">
            {{ number_format((float) $invoice->total_amount, 2) }} تومان
        </span>
    </div>

    <section class="rounded-2xl bg-white dark:bg-slate-900 shadow-sm ring-1 ring-slate-200/70 dark:ring-slate-800">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-xs text-slate-500 dark:text-slate-400">
                        <th class="px-6 py-4 text-right font-medium">محصول</th>
                        <th class="px-6 py-4 text-right font-medium">تعداد</th>
                        <th class="px-6 py-4 text-right font-medium">قیمت واحد</th>
                        <th class="px-6 py-4 text-left font-medium">جمع ردیف</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->items as $item)
                        <tr class="border-t border-slate-100 dark:border-slate-800">
                            <td class="px-6 py-4 text-slate-700 dark:text-slate-200">{{ $item->product->title }}</td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-300">{{ $item->quantity }}</td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-300">{{ number_format((float) $item->unit_price, 2) }}</td>
                            <td class="px-6 py-4 text-left text-slate-700 dark:text-slate-200">{{ number_format((float) $item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <p class="mt-6 text-sm">
        <a href="{{ route('seller.invoices.index') }}" class="text-slate-500 dark:text-slate-400 hover:text-slate-900">بازگشت به فاکتورها</a>
    </p>
@endsection
