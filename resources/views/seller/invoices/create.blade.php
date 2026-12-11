@extends('layouts.seller')

@section('title', 'ثبت فاکتور')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">ثبت فاکتور</h1>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">ورود یا خروج کالا را در انبار ثبت کنید.</p>
    </div>

    @if ($errors->any())
        <div class="mb-6 max-w-2xl rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
            <ul class="flex flex-col gap-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="max-w-2xl rounded-2xl bg-white dark:bg-slate-900 p-6 shadow-sm ring-1 ring-slate-200/70 dark:ring-slate-800 sm:p-8">
        <form method="POST" action="{{ route('seller.invoices.store') }}" class="flex flex-col gap-5">
            @csrf

            <div>
                <label for="type" class="mb-2 block text-xs font-medium text-slate-600 dark:text-slate-300">نوع فاکتور</label>
                <select id="type" name="type" required
                        class="w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2.5 text-sm text-slate-800 dark:text-slate-100 outline-none transition focus:border-slate-400 focus:bg-white dark:focus:bg-slate-700">
                    @foreach ($types as $type)
                        <option value="{{ $type->value }}" @selected(old('type') === $type->value)>
                            {{ $type->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <fieldset class="rounded-xl bg-slate-50 dark:bg-slate-800 p-4">
                <legend class="px-2 text-xs font-medium text-slate-600 dark:text-slate-300">قلم فاکتور</legend>

                <div class="flex flex-col gap-4 pt-2">
                    <div>
                        <label for="product_id" class="mb-2 block text-xs font-medium text-slate-600 dark:text-slate-300">محصول</label>
                        <select id="product_id" name="items[0][product_id]" required
                                class="w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2.5 text-sm text-slate-800 dark:text-slate-100 outline-none transition focus:border-slate-400">
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" @selected((string) old('items.0.product_id') === (string) $product->id)>
                                    {{ $product->title }} (موجودی: {{ $product->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="quantity" class="mb-2 block text-xs font-medium text-slate-600 dark:text-slate-300">تعداد</label>
                            <input id="quantity" name="items[0][quantity]" type="number" min="1" step="1" value="{{ old('items.0.quantity', 1) }}" required
                                   class="w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2.5 text-sm text-slate-800 dark:text-slate-100 outline-none transition focus:border-slate-400">
                        </div>

                        <div>
                            <label for="unit_price" class="mb-2 block text-xs font-medium text-slate-600 dark:text-slate-300">قیمت واحد (تومان)</label>
                            <input id="unit_price" name="items[0][unit_price]" type="number" min="0" step="0.01" value="{{ old('items.0.unit_price', '0.00') }}" required
                                   class="w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2.5 text-sm text-slate-800 dark:text-slate-100 outline-none transition focus:border-slate-400">
                        </div>
                    </div>
                </div>
            </fieldset>

            <div>
                <button type="submit"
                        class="rounded-lg bg-slate-800 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-900">
                    ثبت فاکتور
                </button>
            </div>
        </form>
    </section>

    <p class="mt-6 text-sm">
        <a href="{{ route('seller.invoices.index') }}" class="text-slate-500 dark:text-slate-400 hover:text-slate-900">بازگشت به فاکتورها</a>
    </p>
@endsection
