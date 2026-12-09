@extends('layouts.shop')

@section('title', 'سبد خرید — '.$store->name)

@section('content')
    <h1 class="text-3xl font-semibold tracking-tight">سبد خرید شما</h1>

    @if ($items === [])
        <div class="mt-6 rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
            <p class="text-lg font-medium">سبد خرید شما خالی است.</p>
            <p class="mt-1 text-sm text-stone-500">برای شروع، محصولی را از فروشگاه اضافه کنید.</p>
            <a
                href="{{ route('shop.show', $store) }}"
                class="mt-6 inline-flex rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800"
            >
                ادامه خرید
            </a>
        </div>
    @else
        <div class="mt-6 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-50 text-right text-xs uppercase tracking-wider text-stone-500">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-medium">محصول</th>
                        <th scope="col" class="px-5 py-3 font-medium">تعداد</th>
                        <th scope="col" class="px-5 py-3 font-medium">قیمت واحد</th>
                        <th scope="col" class="px-5 py-3 font-medium">جمع</th>
                        <th scope="col" class="px-5 py-3 text-left font-medium">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @foreach ($items as $item)
                        <tr>
                            <td class="px-5 py-4 font-medium">{{ $item['product']->title }}</td>
                            <td class="px-5 py-4 tabular-nums">{{ $item['quantity'] }}</td>
                            <td class="px-5 py-4 tabular-nums">{{ number_format((float) $item['product']->price, 2) }}</td>
                            <td class="px-5 py-4 tabular-nums">{{ number_format($item['line_total'], 2) }}</td>
                            <td class="px-5 py-4 text-left">
                                <form method="POST" action="{{ route('shop.cart.destroy', [$store, $item['product']]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700">
                                        حذف
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-stone-50">
                    <tr>
                        <th scope="row" colspan="3" class="px-5 py-4 text-left text-sm font-medium text-stone-500">جمع کل</th>
                        <td class="px-5 py-4 text-base font-semibold tabular-nums" colspan="2">{{ number_format($total, 2) }} تومان</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('shop.show', $store) }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">
                ادامه خرید
            </a>
            <a
                href="{{ route('shop.checkout.create', $store) }}"
                class="inline-flex rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800"
            >
                تسویه حساب
            </a>
        </div>
    @endif
@endsection
