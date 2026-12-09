<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Storefront\AddToCartRequest;
use App\Models\Product;
use App\Models\Store;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display the cart of the given store.
     */
    public function show(Store $store, Cart $cart): View
    {
        return view('shop.cart', [
            'store' => $store,
            'items' => $cart->items($store),
            'total' => $cart->total($store),
            'cartCount' => $cart->count($store),
        ]);
    }

    /**
     * Add a published product of the given store to the cart.
     */
    public function store(Store $store, AddToCartRequest $request, Cart $cart): RedirectResponse
    {
        $product = $store->products()
            ->where('is_published', true)
            ->findOrFail($request->integer('product_id'));

        $cart->add($store, $product, $request->integer('quantity'));

        return redirect()
            ->route('shop.show', $store)
            ->with('status', sprintf('"%s" was added to your cart.', $product->title));
    }

    /**
     * Remove a product from the cart.
     */
    public function destroy(Store $store, Product $product, Cart $cart): RedirectResponse
    {
        $cart->remove($store, $product);

        return redirect()
            ->route('shop.cart.show', $store)
            ->with('status', 'Item removed from your cart.');
    }
}
