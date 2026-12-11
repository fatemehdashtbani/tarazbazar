@extends('layouts.seller')

@section('title', 'کالاها و موجودی')

@section('content')
    <div class="mb-8 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">کالاها و موجودی</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">محصولات فروشگاه {{ $store ?? auth()->user()->store?->name }}</p>
        </div>

        <a href="{{ route('seller.products.create') }}"
           class="rounded-lg bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-900">
            + افزودن کالا
        </a>
    </div>

    <section class="rounded-2xl bg-white dark:bg-slate-900 shadow-sm ring-1 ring-slate-200/70 dark:ring-slate-800">
        @if ($products->isEmpty())
            <p class="px-6 py-12 text-center text-sm text-slate-400 dark:text-slate-500">هنوز محصولی ثبت نشده است.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-xs text-slate-500 dark:text-slate-400">
                            <th class="px-6 py-4 text-right font-medium">عنوان</th>
                            <th class="px-6 py-4 text-right font-medium">وضعیت انتشار</th>
                            <th class="px-6 py-4 text-right font-medium">قیمت (تومان)</th>
                            <th class="px-6 py-4 text-right font-medium">موجودی</th>
                            <th class="px-6 py-4 text-left font-medium">عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr class="border-t border-slate-100 dark:border-slate-800">
                                <td class="px-6 py-4">
                                    <a href="{{ route('seller.products.show', $product) }}" class="font-medium text-slate-700 dark:text-slate-200 hover:text-slate-900">
                                        {{ $product->title }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <span @class([
                                            'rounded-full px-2.5 py-1 text-xs font-medium',
                                            'bg-emerald-50 text-emerald-700' => $product->is_published,
                                            'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' => ! $product->is_published,
                                        ])>
                                            {{ $product->is_published ? 'منتشر شده' : 'پیش‌نویس' }}
                                        </span>

                                        <form method="POST" action="{{ route('seller.products.visibility.update', $product) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="is_published" value="{{ $product->is_published ? '0' : '1' }}">
                                            <button type="submit" class="text-xs text-slate-500 dark:text-slate-400 underline-offset-4 hover:text-slate-900 hover:underline">
                                                {{ $product->is_published ? 'لغو انتشار' : 'انتشار' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-700 dark:text-slate-200">{{ number_format((float) $product->price) }}</td>
                                <td class="px-6 py-4 text-slate-700 dark:text-slate-200">{{ $product->stock }} عدد</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-4">
                                        <a href="{{ route('seller.products.edit', $product) }}" class="text-xs text-slate-600 dark:text-slate-300 hover:text-slate-900">
                                            ویرایش
                                        </a>

                                        <form method="POST" action="{{ route('seller.products.destroy', $product) }}"
                                              onsubmit="return confirm('این محصول حذف شود؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs text-red-600 hover:text-red-700">حذف</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 dark:border-slate-800 px-6 py-4">
                {{ $products->links() }}
            </div>
        @endif
    </section>
@endsection
