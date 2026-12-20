<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Concerns\ResolvesCurrentStore;
use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\StoreProductRequest;
use App\Http\Requests\Seller\UpdateProductVisibilityRequest;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    use ResolvesCurrentStore;

    /**
     * The product publication states the seller can filter by.
     */
    private const STATUSES = ['published', 'draft'];

    /**
     * Display the products of the authenticated seller's store.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $store = $this->currentStore($request);

        $products = $store
            ->products()
            ->when($search !== '', fn ($query) => $query->where('title', 'like', '%'.$search.'%'))
            ->when($status === 'published', fn ($query) => $query->where('is_published', true))
            ->when($status === 'draft', fn ($query) => $query->where('is_published', false))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('seller.products.index', [
            'store' => $store,
            'products' => $products,
            'search' => $search,
            'status' => in_array($status, self::STATUSES, true) ? $status : '',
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
            ->with('status', 'محصول ایجاد شد.');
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
    public function update(StoreProductRequest $request, Product $product, ProductService $products): RedirectResponse
    {
        $products->update($this->findOwnedProduct($request, $product), $request->validated());

        return redirect()
            ->route('seller.products.index')
            ->with('status', 'محصول به‌روزرسانی شد.');
    }

    /**
     * Publish or draft the given product.
     */
    public function updateVisibility(UpdateProductVisibilityRequest $request, Product $product): RedirectResponse
    {
        $this->findOwnedProduct($request, $product)->update([
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()
            ->route('seller.products.index')
            ->with('status', 'وضعیت انتشار محصول به‌روزرسانی شد.');
    }

    /**
     * Delete the given product.
     */
    public function destroy(Request $request, Product $product, ProductService $products): RedirectResponse
    {
        $products->delete($this->findOwnedProduct($request, $product));

        return redirect()
            ->route('seller.products.index')
            ->with('status', 'محصول حذف شد.');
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
