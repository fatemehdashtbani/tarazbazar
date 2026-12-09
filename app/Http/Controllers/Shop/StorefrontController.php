<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Support\Cart;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    /**
     * Display the public storefront of the given store.
     */
    public function show(Store $store, Cart $cart): View
    {
        $products = $store->products()
            ->where('is_published', true)
            ->latest()
            ->paginate(12);

        return view('shop.show', [
            'store' => $store,
            'products' => $products,
            'cartCount' => $cart->count($store),
        ]);
    }
}
