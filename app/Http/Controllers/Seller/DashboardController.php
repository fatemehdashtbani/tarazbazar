<?php

namespace App\Http\Controllers\Seller;

use App\Enums\InvoiceType;
use App\Http\Controllers\Concerns\ResolvesCurrentStore;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use ResolvesCurrentStore;

    /**
     * Display the seller dashboard with store figures.
     */
    public function index(Request $request): View
    {
        $store = $this->currentStore($request);

        $salesToday = (float) $store->invoices()
            ->where('type', InvoiceType::Sell)
            ->whereDate('created_at', today())
            ->sum('total_amount');

        $receivedFromCustomers = (float) $store->invoices()
            ->where('type', InvoiceType::Sell)
            ->sum('total_amount');

        $cashAndBank = $receivedFromCustomers - (float) $store->invoices()
            ->where('type', InvoiceType::Buy)
            ->sum('total_amount');

        $lowStockProducts = $store->products()
            ->where('stock', '<=', Product::LOW_STOCK_THRESHOLD)
            ->orderBy('stock')
            ->limit(5)
            ->get();

        $recentInvoices = $store->invoices()
            ->withCount('items')
            ->latest()
            ->limit(5)
            ->get();

        return view('seller.dashboard', [
            'store' => $store,
            'salesToday' => $salesToday,
            'receivedFromCustomers' => $receivedFromCustomers,
            'cashAndBank' => $cashAndBank,
            'lowStockProducts' => $lowStockProducts,
            'recentInvoices' => $recentInvoices,
            'productsCount' => $store->products()->count(),
            'lowStockCount' => $store->products()->where('stock', '<=', Product::LOW_STOCK_THRESHOLD)->count(),
            'products' => $store->products()->latest()->limit(4)->get(),
        ]);
    }
}
