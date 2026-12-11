@extends('layouts.seller')

@section('title', 'افزودن کالا')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">افزودن کالا</h1>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">کالای جدید را برای فروشگاه تعریف کنید.</p>
    </div>

    <section class="max-w-2xl rounded-2xl bg-white dark:bg-slate-900 p-6 shadow-sm ring-1 ring-slate-200/70 dark:ring-slate-800 sm:p-8">
        @include('seller.products._form', [
            'action' => route('seller.products.store'),
            'submitLabel' => 'ایجاد محصول',
        ])
    </section>

    <p class="mt-6 text-sm">
        <a href="{{ route('seller.products.index') }}" class="text-slate-500 dark:text-slate-400 hover:text-slate-900">بازگشت به کالاها</a>
    </p>
@endsection
