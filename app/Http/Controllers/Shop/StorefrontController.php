<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    /**
     * Display the public storefront of the given store.
     */
    public function show(Request $request, Store $store, Cart $cart): View
    {
        $search = trim((string) $request->query('q', ''));

        $products = $store->products()
            ->where('is_published', true)
            ->when($search !== '', fn ($query) => $query->where('title', 'like', '%'.$search.'%'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('shop.show', [
            'store' => $store,
            'products' => $products,
            'search' => $search,
            'cartCount' => $cart->count($store),
        ]);
    }
}
