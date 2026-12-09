@extends('layouts.shop')

@section('title', 'Checkout — '.$store->name)

@section('content')
    <h1 class="text-3xl font-semibold tracking-tight">Checkout</h1>
    <p class="mt-2 text-stone-500">Tell us who the order is for and place it.</p>

    @if ($items === [])
        <div class="mt-6 rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
            <p class="text-lg font-medium">Your cart is empty.</p>
            <a
                href="{{ route('shop.show', $store) }}"
                class="mt-6 inline-flex rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800"
            >
                Back to the storefront
            </a>
        </div>
    @else
        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-5">
            <form
                method="POST"
                action="{{ route('shop.checkout.store', $store) }}"
                class="lg:col-span-3 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm"
            >
                @csrf

                <div class="flex flex-col gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-stone-700">Full name</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            autocomplete="name"
                            class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-stone-500 focus:ring-2 focus:ring-stone-200 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-stone-700">Phone number</label>
                        <input
                            id="phone"
                            name="phone"
                            type="tel"
                            value="{{ old('phone') }}"
                            required
                            autocomplete="tel"
                            placeholder="09120000000"
                            class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-stone-500 focus:ring-2 focus:ring-stone-200 focus:outline-none"
                        >
                    </div>
                </div>

                <button
                    type="submit"
                    class="mt-6 inline-flex w-full justify-center rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800"
                >
                    Place order
                </button>
            </form>

            <aside class="lg:col-span-2 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="text-base font-semibold">Order summary</h2>

                <ul class="mt-4 flex flex-col gap-3 text-sm">
                    @foreach ($items as $item)
                        <li class="flex items-start justify-between gap-3">
                            <span class="min-w-0">
                                <span class="block truncate font-medium">{{ $item['product']->title }}</span>
                                <span class="text-stone-500">{{ $item['quantity'] }} × {{ number_format((float) $item['product']->price, 2) }}</span>
                            </span>
                            <span class="tabular-nums">{{ number_format($item['line_total'], 2) }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-5 flex items-center justify-between border-t border-stone-200 pt-4 text-sm">
                    <span class="font-medium text-stone-500">Total</span>
                    <span class="text-base font-semibold tabular-nums">{{ number_format($total, 2) }}</span>
                </div>

                <a href="{{ route('shop.cart.show', $store) }}" class="mt-5 inline-block text-sm font-medium text-stone-600 hover:text-stone-900">
                    Back to cart
                </a>
            </aside>
        </div>
    @endif
@endsection
