<?php

namespace App\Http\Controllers\Shop;

use App\Enums\InvoiceType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Storefront\CheckoutRequest;
use App\Models\Store;
use App\Services\InvoiceService;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Show the checkout form with the cart summary.
     */
    public function create(Store $store, Cart $cart): View|RedirectResponse
    {
        if (auth()->guest()) {
            return redirect()->guest(route('login'));
        }

        return view('shop.checkout', [
            'store' => $store,
            'items' => $cart->items($store),
            'total' => $cart->total($store),
            'cartCount' => $cart->count($store),
        ]);
    }

    /**
     * Turn the cart into a sell invoice and decrement the stock.
     */
    public function store(
        CheckoutRequest $request,
        Store $store,
        Cart $cart,
        InvoiceService $invoices,
    ): RedirectResponse {
        if (auth()->guest()) {
            return redirect()->guest(route('login'));
        }

        $lines = $cart->items($store);

        if ($lines === []) {
            throw ValidationException::withMessages([
                'cart' => 'سبد خرید شما خالی است.',
            ]);
        }

        $items = array_map(fn (array $line): array => [
            'product_id' => $line['product']->getKey(),
            'quantity' => $line['quantity'],
            'unit_price' => $line['product']->price,
        ], $lines);

        try {
            $invoice = $invoices->create($store, InvoiceType::Sell, $items, [
                'customer_name' => $request->validated('name'),
                'customer_phone' => $request->validated('phone'),
            ]);
        } catch (ValidationException $exception) {
            throw ValidationException::withMessages([
                'cart' => (string) collect($exception->errors())->flatten()->first(),
            ]);
        }

        $cart->clear();

        $request->session()->push('orders', $invoice->getKey());

        return redirect()
            ->route('shop.show', $store)
            ->with('status', sprintf('سفارش شماره %d با موفقیت ثبت شد. از خرید شما سپاسگزاریم!', $invoice->getKey()));
    }
}
