@extends('layouts.shop')

@section('title', 'سبد خرید — '.$store->name)

@section('content')
    <h1 class="text-3xl font-semibold tracking-tight">سبد خرید شما</h1>

    @if ($items === [])
        <div class="mt-6 rounded-2xl border border-dashed border-stone-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-6 py-16 text-center">
            <p class="text-lg font-medium">سبد خرید شما خالی است.</p>
            <p class="mt-1 text-sm text-stone-500 dark:text-slate-400">برای شروع، محصولی را از فروشگاه اضافه کنید.</p>
            <a
                href="{{ route('shop.show', $store) }}"
                class="mt-6 inline-flex rounded-lg bg-stone-900 dark:bg-white dark:text-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800 dark:hover:bg-slate-200"
            >
                ادامه خرید
            </a>
        </div>
    @else
        <div class="mt-6 overflow-hidden rounded-2xl border border-stone-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
            <table class="min-w-full divide-y divide-stone-200 dark:divide-slate-800 text-sm">
                <thead class="bg-stone-50 dark:bg-slate-800/60 text-right text-xs uppercase tracking-wider text-stone-500 dark:text-slate-400">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-medium">محصول</th>
                        <th scope="col" class="px-5 py-3 font-medium">تعداد</th>
                        <th scope="col" class="px-5 py-3 font-medium">قیمت واحد</th>
                        <th scope="col" class="px-5 py-3 font-medium">جمع</th>
                        <th scope="col" class="px-5 py-3 text-left font-medium">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-slate-800">
                    @foreach ($items as $item)
                        <tr>
                            <td class="px-5 py-4 font-medium">
                                <div class="flex items-center gap-3">
                                    @if ($item['product']->image_url)
                                        <img src="{{ $item['product']->image_url }}" alt="{{ $item['product']->title }}"
                                             class="h-10 w-10 shrink-0 rounded-lg object-cover ring-1 ring-stone-200 dark:ring-slate-700">
                                    @endif
                                    <span>{{ $item['product']->title }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 tabular-nums">{{ $item['quantity'] }}</td>
                            <td class="px-5 py-4 tabular-nums">{{ number_format((float) $item['product']->price) }}</td>
                            <td class="px-5 py-4 tabular-nums">{{ number_format($item['line_total']) }}</td>
                            <td class="px-5 py-4 text-left">
                                <form method="POST" action="{{ route('shop.cart.destroy', [$store, $item['product']]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-medium text-red-600 dark:text-red-400 hover:text-red-700 dark:text-red-300">
                                        حذف
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-stone-50 dark:bg-slate-800/60">
                    <tr>
                        <th scope="row" colspan="3" class="px-5 py-4 text-left text-sm font-medium text-stone-500 dark:text-slate-400">جمع کل</th>
                        <td class="px-5 py-4 text-base font-semibold tabular-nums" colspan="2">{{ number_format($total) }} تومان</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('shop.show', $store) }}" class="text-sm font-medium text-stone-600 dark:text-slate-300 hover:text-stone-900">
                ادامه خرید
            </a>
            <a
                href="{{ route('shop.checkout.create', $store) }}"
                class="inline-flex rounded-lg bg-stone-900 dark:bg-white dark:text-slate-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800 dark:hover:bg-slate-200"
            >
                تسویه حساب
            </a>
        </div>
    @endif
@endsection
