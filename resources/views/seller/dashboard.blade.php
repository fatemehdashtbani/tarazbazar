@extends('layouts.seller')

@section('title', 'داشبورد فروشگاه')

@section('content')
    <div class="mb-8 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">داشبورد فروشگاه</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ auth()->user()->name }}، به پنل مدیریت حسابداری خوش آمدید.</p>
        </div>

        <span class="rounded-full bg-white dark:bg-slate-900 px-4 py-2 text-xs font-medium text-slate-600 dark:text-slate-300 shadow-sm ring-1 ring-slate-200 dark:ring-slate-800">
            واحد پول: تومان
        </span>
    </div>

    @php
        $stats = [
            ['label' => 'فروش امروز', 'value' => number_format($salesToday), 'caption' => 'تومان'],
            ['label' => 'دریافتی از مشتریان', 'value' => number_format($receivedFromCustomers), 'caption' => 'تومان'],
            ['label' => 'موجودی حساب', 'value' => number_format($cashAndBank), 'caption' => 'تومان'],
            ['label' => 'کالاهای نیازمند بررسی', 'value' => number_format($lowStockCount), 'caption' => 'کالای کم‌موجودی'],
            ['label' => 'تعداد کالاهای ثبت‌شده', 'value' => number_format($productsCount), 'caption' => 'کالای فعال'],
        ];
    @endphp

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ($stats as $stat)
            <div class="rounded-2xl bg-white dark:bg-slate-900 px-5 py-6 text-center shadow-sm ring-1 ring-slate-200/70 dark:ring-slate-800">
                <p class="text-sm text-slate-500 dark:text-slate-400">{{ $stat['label'] }}</p>
                <p class="mt-3 text-3xl font-bold text-slate-800 dark:text-slate-100">{{ $stat['value'] }}</p>
                <p class="mt-2 text-xs text-slate-400 dark:text-slate-500">{{ $stat['caption'] }}</p>
            </div>
        @endforeach
    </div>

    <h2 class="mb-4 mt-10 text-base font-bold text-slate-700 dark:text-slate-200">دسترسی سریع</h2>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('seller.dashboard') }}#add-product"
           class="rounded-2xl bg-white dark:bg-slate-900 p-6 text-center shadow-sm ring-1 ring-slate-200/70 dark:ring-slate-800 transition hover:ring-slate-300">
            <p class="text-base font-semibold text-slate-800 dark:text-slate-100">+ افزودن کالا</p>
            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">تعریف کالای جدید در فروشگاه</p>
        </a>

        <a href="{{ route('seller.products.index') }}"
           class="rounded-2xl bg-white dark:bg-slate-900 p-6 text-center shadow-sm ring-1 ring-slate-200/70 dark:ring-slate-800 transition hover:ring-slate-300">
            <p class="text-base font-semibold text-slate-800 dark:text-slate-100">فهرست کالاها</p>
            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">مشاهده قیمت‌ها و موجودی</p>
        </a>

        <a href="{{ route('seller.invoices.create') }}"
           class="rounded-2xl bg-white dark:bg-slate-900 p-6 text-center shadow-sm ring-1 ring-slate-200/70 dark:ring-slate-800 transition hover:ring-slate-300">
            <p class="text-base font-semibold text-slate-800 dark:text-slate-100">+ ثبت فاکتور فروش</p>
            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">ثبت فروش و خروج کالا از انبار</p>
        </a>

        <a href="{{ route('seller.invoices.index') }}"
           class="rounded-2xl bg-white dark:bg-slate-900 p-6 text-center shadow-sm ring-1 ring-slate-200/70 dark:ring-slate-800 transition hover:ring-slate-300">
            <p class="text-base font-semibold text-slate-800 dark:text-slate-100">گردش انبار</p>
            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">مشاهده سوابق ورود و خروج کالا</p>
        </a>
    </div>

    <section id="add-product" class="mt-8 rounded-2xl bg-white dark:bg-slate-900 p-6 shadow-sm ring-1 ring-slate-200/70 dark:ring-slate-800 sm:p-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-base font-bold text-slate-800 dark:text-slate-100">افزودن محصول به فروشگاه</h2>
            <a href="{{ route('seller.products.index') }}" class="text-xs text-slate-500 dark:text-slate-400 hover:text-slate-800">
                فهرست کامل کالاها
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                <ul class="flex flex-col gap-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('seller.products.store') }}" class="grid grid-cols-1 gap-4 md:grid-cols-4 md:items-end">
            @csrf

            <div class="md:col-span-2">
                <label for="title" class="mb-2 block text-xs font-medium text-slate-600 dark:text-slate-300">عنوان کالا</label>
                <input id="title" name="title" type="text" value="{{ old('title') }}" required
                       class="w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2.5 text-sm text-slate-800 dark:text-slate-100 outline-none transition focus:border-slate-400 focus:bg-white dark:focus:bg-slate-700">
            </div>

            <div>
                <label for="price" class="mb-2 block text-xs font-medium text-slate-600 dark:text-slate-300">قیمت (تومان)</label>
                <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price') }}" required
                       class="w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2.5 text-sm text-slate-800 dark:text-slate-100 outline-none transition focus:border-slate-400 focus:bg-white dark:focus:bg-slate-700">
            </div>

            <div>
                <label for="stock" class="mb-2 block text-xs font-medium text-slate-600 dark:text-slate-300">موجودی</label>
                <input id="stock" name="stock" type="number" step="1" min="0" value="{{ old('stock', 0) }}" required
                       class="w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2.5 text-sm text-slate-800 dark:text-slate-100 outline-none transition focus:border-slate-400 focus:bg-white dark:focus:bg-slate-700">
            </div>

            <div class="md:col-span-4">
                <button type="submit"
                        class="rounded-lg bg-slate-800 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-900">
                    افزودن محصول
                </button>
            </div>
        </form>

        @if ($products->isNotEmpty())
            <div class="mt-6 border-t border-slate-100 dark:border-slate-800 pt-5">
                <p class="mb-3 text-xs text-slate-500 dark:text-slate-400">آخرین محصولات ثبت‌شده</p>
                <ul class="flex flex-wrap gap-2">
                    @foreach ($products as $product)
                        <li class="rounded-full bg-slate-100 dark:bg-slate-800 px-3 py-1 text-xs text-slate-600 dark:text-slate-300">
                            {{ $product->title }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>

    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <section class="rounded-2xl bg-white dark:bg-slate-900 p-6 shadow-sm ring-1 ring-slate-200/70 dark:ring-slate-800">
            <h2 class="mb-4 text-base font-bold text-slate-800 dark:text-slate-100">آخرین فاکتورهای فروش</h2>

            @if ($recentInvoices->isEmpty())
                <p class="py-8 text-center text-sm text-slate-400 dark:text-slate-500">هنوز فاکتور فروشی ثبت نشده است.</p>
            @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-xs text-slate-500 dark:text-slate-400">
                            <th class="pb-3 text-right font-medium">شماره</th>
                            <th class="pb-3 text-right font-medium">نوع</th>
                            <th class="pb-3 text-right font-medium">اقلام</th>
                            <th class="pb-3 text-left font-medium">مبلغ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentInvoices as $invoice)
                            <tr class="border-t border-slate-100 dark:border-slate-800">
                                <td class="py-3">
                                    <a href="{{ route('seller.invoices.show', $invoice) }}" class="font-medium text-slate-700 dark:text-slate-200 hover:text-slate-900">
                                        #{{ $invoice->id }}
                                    </a>
                                </td>
                                <td class="py-3 text-slate-600 dark:text-slate-300">{{ $invoice->type->label() }}</td>
                                <td class="py-3 text-slate-600 dark:text-slate-300">{{ $invoice->items_count }}</td>
                                <td class="py-3 text-left text-slate-700 dark:text-slate-200">{{ number_format((float) $invoice->total_amount) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>

        <section class="rounded-2xl bg-white dark:bg-slate-900 p-6 shadow-sm ring-1 ring-slate-200/70 dark:ring-slate-800">
            <h2 class="mb-4 text-base font-bold text-slate-800 dark:text-slate-100">هشدار موجودی کالا</h2>

            @if ($lowStockProducts->isEmpty())
                <p class="py-8 text-center text-sm text-slate-400 dark:text-slate-500">پس از ثبت کالاها، هشدارهای موجودی در این قسمت نمایش داده می‌شوند.</p>
            @else
                <ul class="flex flex-col gap-3">
                    @foreach ($lowStockProducts as $product)
                        <li class="flex items-center justify-between gap-3 border-b border-slate-100 dark:border-slate-800 pb-3 last:border-0 last:pb-0">
                            <a href="{{ route('seller.products.edit', $product) }}" class="truncate text-sm text-slate-700 dark:text-slate-200 hover:text-slate-900">
                                {{ $product->title }}
                            </a>
                            <span class="shrink-0 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700">
                                {{ $product->stock }} عدد
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
