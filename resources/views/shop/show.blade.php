@extends('layouts.shop')

@section('title', $search !== '' ? 'جستجو: '.$search : $store->name)

@section('content')
    <section class="mb-8">
        <h1 class="text-3xl font-semibold tracking-tight">
            {{ $search !== '' ? 'نتایج جستجو برای «'.$search.'»' : $store->name }}
        </h1>
        <p class="mt-2 text-stone-500 dark:text-slate-400">
            @if ($search !== '')
                {{ $products->total() }} محصول پیدا شد.
                <a href="{{ route('shop.show', $store) }}" class="mr-2 underline underline-offset-4 hover:text-stone-900 dark:hover:text-white">نمایش همه محصولات</a>
            @else
                محصولات منتشرشده این فروشگاه را ببینید.
            @endif
        </p>
    </section>

    @if ($products->isEmpty())
        <div class="rounded-2xl border border-dashed border-stone-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-6 py-16 text-center">
            @if ($search !== '')
                <p class="text-lg font-medium">محصولی با این جستجو پیدا نشد.</p>
                <p class="mt-1 text-sm text-stone-500 dark:text-slate-400">واژه دیگری را امتحان کنید.</p>
            @else
                <p class="text-lg font-medium">این فروشگاه هنوز محصولی منتشر نکرده است.</p>
                <p class="mt-1 text-sm text-stone-500 dark:text-slate-400">لطفاً بعداً دوباره سر بزنید.</p>
            @endif
        </div>
    @else
        <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" aria-label="محصولات">
            @foreach ($products as $product)
                <article class="flex flex-col rounded-2xl border border-stone-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm transition hover:shadow-md">
                    @if ($product->image_url)
                        <img
                            src="{{ $product->image_url }}"
                            alt="{{ $product->title }}"
                            loading="lazy"
                            class="h-40 w-full rounded-xl object-cover"
                        >
                    @else
                        <div class="flex h-40 items-center justify-center rounded-xl bg-stone-100 dark:bg-slate-800 text-stone-400 dark:text-slate-500">
                            <span class="text-xs uppercase tracking-wider">تصویر محصول</span>
                        </div>
                    @endif

                    <h2 class="mt-4 line-clamp-2 text-base font-semibold">{{ $product->title }}</h2>

                    <p class="mt-2 text-xl font-semibold tabular-nums">
                        {{ number_format((float) $product->price) }}
                        <span class="text-sm font-normal text-stone-500 dark:text-slate-400">تومان</span>
                    </p>

                    <p @class([
                        'mt-1 text-xs font-medium',
                        'text-emerald-600 dark:text-emerald-400' => $product->stock > 0,
                        'text-red-600 dark:text-red-400' => $product->stock === 0,
                    ])>
                        {{ $product->stock > 0 ? 'موجودی: '.$product->stock.' عدد' : 'ناموجود' }}
                    </p>

                    <form method="POST" action="{{ route('shop.cart.store', $store) }}" class="mt-auto pt-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button
                            type="submit"
                            @disabled($product->stock === 0)
                            class="w-full rounded-lg bg-stone-900 dark:bg-white dark:text-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800 dark:hover:bg-slate-200 disabled:cursor-not-allowed disabled:bg-stone-300 disabled:text-stone-500"
                        >
                            {{ $product->stock === 0 ? 'ناموجود' : 'افزودن به سبد خرید' }}
                        </button>
                    </form>
                </article>
            @endforeach
        </section>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @endif
@endsection
