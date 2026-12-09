<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\View\View;

class OrderHistoryController extends Controller
{
    /**
     * Display the invoices that were checked out during the current session.
     */
    public function index(Store $store): View
    {
        $invoiceIds = collect(session('orders', []))
            ->map(fn (mixed $id): int => (int) $id)
            ->unique()
            ->values();

        $invoices = $store->invoices()
            ->whereIn('id', $invoiceIds)
            ->latest('id')
            ->get();

        return view('shop.orders', [
            'store' => $store,
            'invoices' => $invoices,
        ]);
    }
}
