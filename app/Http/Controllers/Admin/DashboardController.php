<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InvoiceType;
use App\Enums\StorePlan;
use App\Enums\StoreStatus;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Store;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the platform admin dashboard.
     */
    public function index(): View
    {
        $stores = Store::query()
            ->withCount(['products', 'invoices'])
            ->latest()
            ->get();

        $stats = [
            'stores' => $stores->count(),
            'active' => $stores->filter(fn (Store $store) => $store->status === StoreStatus::Active)->count(),
            'pro' => $stores->filter(fn (Store $store) => $store->plan === StorePlan::Pro)->count(),
            'revenue' => (float) Invoice::query()
                ->where('type', InvoiceType::Sell)
                ->sum('total_amount'),
        ];

        return view('admin.dashboard', [
            'stores' => $stores,
            'stats' => $stats,
        ]);
    }
}
