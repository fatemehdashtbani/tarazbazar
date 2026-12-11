@extends('layouts.seller')

@section('title', $product->title)

@section('content')
    <div class="mb-8 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">{{ $product->title }}</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $product->is_published ? 'منتشر شده' : 'پیش‌نویس' }}</p>
        </div>

        <a href="{{ route('seller.products.edit', $product) }}"
           class="rounded-lg bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-900">
            ویرایش کالا
        </a>
    </div>

    <section class="max-w-2xl rounded-2xl bg-white dark:bg-slate-900 p-6 shadow-sm ring-1 ring-slate-200/70 dark:ring-slate-800 sm:p-8">
        @if ($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->title }}"
                 class="mb-6 h-48 w-full rounded-xl object-cover ring-1 ring-slate-200 dark:ring-slate-700">
        @else
            <div class="mb-6 flex h-32 items-center justify-center rounded-xl bg-slate-100 text-xs text-slate-400 dark:bg-slate-800 dark:text-slate-500">
                بدون عکس
            </div>
        @endif

        <dl class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <div>
                <dt class="text-xs text-slate-500 dark:text-slate-400">قیمت</dt>
                <dd class="mt-2 text-base font-semibold text-slate-800 dark:text-slate-100">{{ number_format((float) $product->price) }} تومان</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500 dark:text-slate-400">موجودی</dt>
                <dd class="mt-2 text-base font-semibold text-slate-800 dark:text-slate-100">{{ $product->stock }} عدد</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500 dark:text-slate-400">وضعیت انتشار</dt>
                <dd class="mt-2 text-base font-semibold text-slate-800 dark:text-slate-100">{{ $product->is_published ? 'منتشر شده' : 'پیش‌نویس' }}</dd>
            </div>
        </dl>
    </section>

    <p class="mt-6 text-sm">
        <a href="{{ route('seller.products.index') }}" class="text-slate-500 dark:text-slate-400 hover:text-slate-900">بازگشت به کالاها</a>
    </p>
@endsection
