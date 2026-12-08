<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\StoreProductRequest;
use App\Models\Product;
use App\Models\Store;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display the products of the authenticated seller's store.
     */
    public function index(Request $request): View
    {
        $products = $this->currentStore($request)
            ->products()
            ->latest()
            ->paginate(15);

        return view('seller.products.index', [
            'products' => $products,
        ]);
    }

    /**
     * Show the form for creating a product.
     */
    public function create(): View
    {
        return view('seller.products.create');
    }

    /**
     * Store a newly created product for the authenticated seller's store.
     */
    public function store(StoreProductRequest $request, ProductService $products): RedirectResponse
    {
        $products->create($this->currentStore($request), $request->validated());

        return redirect()
            ->route('seller.products.index')
            ->with('status', 'Product created.');
    }

    /**
     * Display the given product.
     */
    public function show(Request $request, Product $product): View
    {
        return view('seller.products.show', [
            'product' => $this->findOwnedProduct($request, $product),
        ]);
    }

    /**
     * Show the form for editing the given product.
     */
    public function edit(Request $request, Product $product): View
    {
        return view('seller.products.edit', [
            'product' => $this->findOwnedProduct($request, $product),
        ]);
    }

    /**
     * Update the given product.
     */
    public function update(StoreProductRequest $request, Product $product): RedirectResponse
    {
        $this->findOwnedProduct($request, $product)->update($request->validated());

        return redirect()
            ->route('seller.products.index')
            ->with('status', 'Product updated.');
    }

    /**
     * Delete the given product.
     */
    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $this->findOwnedProduct($request, $product)->delete();

        return redirect()
            ->route('seller.products.index')
            ->with('status', 'Product deleted.');
    }

    /**
     * Resolve the store that belongs to the authenticated seller.
     */
    private function currentStore(Request $request): Store
    {
        $store = $request->user()->store;

        abort_if($store === null, 403, 'No store is associated with this account.');

        return $store;
    }

    /**
     * Resolve the product only when it belongs to the authenticated seller's store.
     */
    private function findOwnedProduct(Request $request, Product $product): Product
    {
        return $this->currentStore($request)
            ->products()
            ->findOrFail($product->getKey());
    }
}
