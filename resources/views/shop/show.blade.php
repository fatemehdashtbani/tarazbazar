@extends('layouts.shop')

@section('title', $store->name)

@section('content')
    <section class="mb-8">
        <h1 class="text-3xl font-semibold tracking-tight">{{ $store->name }}</h1>
        <p class="mt-2 text-stone-500">Browse the products this store has published.</p>
    </section>

    @if ($products->isEmpty())
        <div class="rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
            <p class="text-lg font-medium">This store has no published products yet.</p>
            <p class="mt-1 text-sm text-stone-500">Please check back later.</p>
        </div>
    @else
        <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" aria-label="Products">
            @foreach ($products as $product)
                <article class="flex flex-col rounded-2xl border border-stone-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                    <div class="flex h-32 items-center justify-center rounded-xl bg-stone-100 text-stone-400">
                        <span class="text-xs uppercase tracking-wider">Product image</span>
                    </div>

                    <h2 class="mt-4 line-clamp-2 text-base font-semibold">{{ $product->title }}</h2>

                    <p class="mt-2 text-xl font-semibold tabular-nums">{{ number_format((float) $product->price, 2) }}</p>

                    <p @class([
                        'mt-1 text-xs font-medium',
                        'text-emerald-600' => $product->stock > 0,
                        'text-red-600' => $product->stock === 0,
                    ])>
                        {{ $product->stock > 0 ? 'In stock: '.$product->stock : 'Out of stock' }}
                    </p>

                    <form method="POST" action="{{ route('shop.cart.store', $store) }}" class="mt-auto pt-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button
                            type="submit"
                            @disabled($product->stock === 0)
                            class="w-full rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800 disabled:cursor-not-allowed disabled:bg-stone-300 disabled:text-stone-500"
                        >
                            {{ $product->stock === 0 ? 'Unavailable' : 'Add to cart' }}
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
