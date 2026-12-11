@extends('layouts.seller')

@section('title', 'کالاها و موجودی')

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">کالاها و موجودی</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">محصولات فروشگاه {{ $store ?? auth()->user()->store?->name }}</p>
        </div>

        <a href="{{ route('seller.products.create') }}"
           class="rounded-lg bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-900">
            + افزودن کالا
        </a>
    </div>

    <form method="GET" action="{{ route('seller.products.index') }}"
          class="mb-6 flex flex-col gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200/70 sm:flex-row sm:items-center dark:bg-slate-900 dark:ring-slate-800">
        <div class="flex-1">
            <label for="products-search" class="sr-only">جستجوی کالا</label>
            <div class="relative">
                <input id="products-search" name="q" type="search" value="{{ $search }}" placeholder="جستجو در عنوان کالاها..."
                       class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2.5 pr-10 pl-3 text-sm text-slate-800 outline-none transition focus:border-slate-400 focus:bg-white dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:focus:bg-slate-700">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="pointer-events-none absolute inset-y-0 right-3 my-auto h-4 w-4 text-slate-400" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-3.5-3.5"/>
                </svg>
            </div>
        </div>

        <div class="sm:w-44">
            <label for="products-status" class="sr-only">وضعیت انتشار</label>
            <select id="products-status" name="status"
                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:border-slate-400 focus:bg-white dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:focus:bg-slate-700">
                <option value="" @selected($status === '')>همه وضعیت‌ها</option>
                <option value="published" @selected($status === 'published')>منتشر شده</option>
                <option value="draft" @selected($status === 'draft')>پیش‌نویس</option>
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="rounded-lg bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-900">
                جستجو
            </button>

            @if ($search !== '' || $status !== '')
                <a href="{{ route('seller.products.index') }}"
                   class="rounded-lg px-3 py-2.5 text-sm text-slate-500 underline-offset-4 hover:text-slate-900 hover:underline dark:text-slate-400 dark:hover:text-white">
                    پاک کردن
                </a>
            @endif
        </div>
    </form>

    <section class="rounded-2xl bg-white dark:bg-slate-900 shadow-sm ring-1 ring-slate-200/70 dark:ring-slate-800">
        @if ($products->isEmpty())
            <p class="px-6 py-12 text-center text-sm text-slate-400 dark:text-slate-500">
                {{ $search !== '' || $status !== '' ? 'محصولی با این جستجو پیدا نشد.' : 'هنوز محصولی ثبت نشده است.' }}
            </p>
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
                                    <div class="flex items-center gap-3">
                                        @if ($product->image_url)
                                            <img src="{{ $product->image_url }}" alt="{{ $product->title }}"
                                                 class="h-10 w-10 shrink-0 rounded-lg object-cover ring-1 ring-slate-200 dark:ring-slate-700">
                                        @else
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-[10px] text-slate-400 dark:bg-slate-800 dark:text-slate-500">
                                                بدون عکس
                                            </span>
                                        @endif

                                        <a href="{{ route('seller.products.show', $product) }}" class="font-medium text-slate-700 dark:text-slate-200 hover:text-slate-900">
                                            {{ $product->title }}
                                        </a>
                                    </div>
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
