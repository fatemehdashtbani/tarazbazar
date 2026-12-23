<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InvoiceType;
use App\Enums\PlanResource;
use App\Enums\StorePlan;
use App\Enums\StoreStatus;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Store;
use App\Models\SubscriptionPayment;
use App\Services\PlanLimitService;
use App\Support\JalaliDate;
use App\Support\SalesDateRange;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Chart periods available below the summary cards.
     *
     * @var array<int, string>
     */
    private const CHART_MODES = ['daily', 'monthly'];

    /**
     * Percentage of a plan limit at which a store gets a near-limit alert.
     */
    private const NEAR_LIMIT_PERCENT = 80;

    /**
     * Days before the Pro expiry that a store appears in follow-up lists.
     */
    private const EXPIRY_WARNING_DAYS = 14;

    /**
     * Display the platform admin dashboard.
     */
    public function index(Request $request, PlanLimitService $limits): View
    {
        $search = trim((string) $request->query('q', ''));
        $plan = StorePlan::tryFrom((string) $request->query('plan', ''))?->value ?? '';
        $status = StoreStatus::tryFrom((string) $request->query('status', ''))?->value ?? '';
        $range = SalesDateRange::normalize($request->query('range', ''));
        $salesFrom = SalesDateRange::from($range);
        $chartMode = in_array($request->query('chart'), self::CHART_MODES, true)
            ? (string) $request->query('chart')
            : 'daily';

        $stores = Store::query()
            ->when($search !== '', fn ($query) => $query->where('name', 'like', '%'.$search.'%'))
            ->when($plan !== '', fn ($query) => $query->where('plan', $plan))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->withCount(['products', 'invoices'])
            ->withSum(
                ['invoices as sales_total' => fn ($query) => $query
                    ->where('type', InvoiceType::Sell)
                    ->when($salesFrom !== null, fn ($query) => $query->where('created_at', '>=', $salesFrom))],
                'total_amount',
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalStores = Store::query()->count();
        $proStores = Store::query()->where('plan', StorePlan::Pro)->count();

        $stats = [
            'stores' => $totalStores,
            'active' => Store::query()->where('status', StoreStatus::Active)->count(),
            'pro' => $proStores,
            'revenue' => (float) Invoice::query()
                ->where('type', InvoiceType::Sell)
                ->when($salesFrom !== null, fn ($query) => $query->where('created_at', '>=', $salesFrom))
                ->sum('total_amount'),
            'subscription_revenue' => (float) SubscriptionPayment::query()->where('status', SubscriptionPayment::STATUS_PAID)->sum('amount'),
            'conversion' => $totalStores > 0 ? (int) round($proStores / $totalStores * 100) : 0,
        ];

        $recentInvoices = Invoice::query()
            ->with('store')
            ->latest()
            ->limit(10)
            ->get();

        $alerts = [
            'suspended' => Store::query()
                ->where('status', StoreStatus::Suspended)
                ->orderBy('name')
                ->get(),
            'without_products' => Store::query()
                ->doesntHave('products')
                ->orderBy('name')
                ->get(),
            'near_limit' => $this->nearLimitStores($limits),
        ];

        $followUps = [
            'expiring' => Store::query()
                ->where('plan', StorePlan::Pro)
                ->whereNotNull('pro_expires_at')
                ->where('pro_expires_at', '<=', now()->addDays(self::EXPIRY_WARNING_DAYS))
                ->orderBy('pro_expires_at')
                ->get(),
        ];

        return view('admin.dashboard', [
            'stores' => $stores,
            'stats' => $stats,
            'search' => $search,
            'plan' => $plan,
            'status' => $status,
            'range' => $range,
            'ranges' => SalesDateRange::OPTIONS,
            'recentInvoices' => $recentInvoices,
            'alerts' => $alerts,
            'followUps' => $followUps,
            'chartMode' => $chartMode,
            'salesChart' => $this->salesChart($chartMode),
        ]);
    }

    /**
     * Build the sales chart labels (Solar Hijri) and values for the given mode.
     *
     * @return array{mode: string, labels: array<int, string>, values: array<int, float>}
     */
    private function salesChart(string $mode): array
    {
        $invoices = Invoice::query()->where('type', InvoiceType::Sell);

        if ($mode === 'monthly') {
            $start = now()->startOfMonth()->subMonths(11);
            $labels = [];
            $tooltips = [];
            $keys = [];

            for ($i = 0; $i < 12; $i++) {
                $date = $start->copy()->addMonths($i);
                $labels[] = JalaliDate::format($date, '{M} {Y}');
                $tooltips[] = JalaliDate::format($date, '{Y}/{m}');
                $keys[] = $date->format('Y-m');
            }

            $totals = $invoices->where('created_at', '>=', $start)
                ->get(['total_amount', 'created_at'])
                ->groupBy(fn (Invoice $invoice): string => $invoice->created_at?->format('Y-m') ?? '')
                ->map(fn (Collection $group): float => (float) $group->sum('total_amount'));

            return [
                'mode' => 'monthly',
                'labels' => $labels,
                'tooltips' => $tooltips,
                'values' => array_map(fn (string $key): float => (float) ($totals[$key] ?? 0), $keys),
            ];
        }

        $start = now()->startOfDay()->subDays(13);
        $labels = [];
        $tooltips = [];
        $keys = [];

        for ($i = 0; $i < 14; $i++) {
            $date = $start->copy()->addDays($i);
            $labels[] = JalaliDate::format($date, '{j} {M}');
            $tooltips[] = JalaliDate::format($date, '{Y}/{m}/{d}');
            $keys[] = $date->format('Y-m-d');
        }

        $totals = $invoices->where('created_at', '>=', $start)
            ->get(['total_amount', 'created_at'])
            ->groupBy(fn (Invoice $invoice): string => $invoice->created_at?->format('Y-m-d') ?? '')
            ->map(fn (Collection $group): float => (float) $group->sum('total_amount'));

        return [
            'mode' => 'daily',
            'labels' => $labels,
            'tooltips' => $tooltips,
            'values' => array_map(fn (string $key): float => (float) ($totals[$key] ?? 0), $keys),
        ];
    }

    /**
     * Find free stores that used at least 80% of a plan limit on products or invoices.
     *
     * @return Collection<int, array{store: Store, resource: PlanResource, count: int, limit: int}>
     */
    private function nearLimitStores(PlanLimitService $limits): Collection
    {
        $resources = [
            ['resource' => PlanResource::Products, 'count' => 'products_count'],
            ['resource' => PlanResource::Invoices, 'count' => 'invoices_count'],
        ];

        $nearLimit = collect();

        Store::query()
            ->where('plan', StorePlan::Free)
            ->withCount(['products', 'invoices'])
            ->orderBy('name')
            ->get()
            ->each(function (Store $store) use ($limits, $resources, $nearLimit): void {
                foreach ($resources as $item) {
                    $limit = $limits->limit($store, $item['resource']);

                    if ($limit === null || $limit <= 0) {
                        continue;
                    }

                    $count = (int) $store->{$item['count']};
                    $threshold = (int) ceil($limit * self::NEAR_LIMIT_PERCENT / 100);

                    if ($count >= $threshold) {
                        $nearLimit->push([
                            'store' => $store,
                            'resource' => $item['resource'],
                            'count' => $count,
                            'limit' => $limit,
                        ]);
                    }
                }
            });

        return $nearLimit;
    }
}
