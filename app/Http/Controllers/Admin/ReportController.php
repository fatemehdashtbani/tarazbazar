<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InvoiceType;
use App\Enums\StorePlan;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Store;
use App\Models\SubscriptionPayment;
use App\Support\JalaliDate;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Display the financial report: monthly sales, plan shares and monthly subscription revenue.
     */
    public function index(Request $request): View
    {
        return view('admin.reports.index', $this->reportData($request));
    }

    /**
     * Download the filtered financial report as a CSV file.
     */
    public function export(Request $request): StreamedResponse
    {
        $data = $this->reportData($request);
        $filename = 'financial-report-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($data): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['بخش', 'عنوان', 'مقدار', 'توضیح'], ',', '"', '');

            fputcsv($handle, ['خلاصه', 'کل فروش فروشگاه‌ها (تومان)', number_format($data['salesTotal'], 0, '.', ''), $data['periodLabel']]);
            fputcsv($handle, ['خلاصه', 'کل درآمد اشتراک Pro (تومان)', number_format($data['subscriptionTotal'], 0, '.', ''), $data['periodLabel']]);
            fputcsv($handle, ['خلاصه', 'کل فروشگاه‌ها', $data['totalStores'], '']);

            foreach ($data['planShares'] as $share) {
                fputcsv($handle, [
                    'سهم پلن',
                    $share['plan']->label(),
                    number_format($share['sales'], 0, '.', ''),
                    'تعداد فروشگاه: '.$share['stores'].' — سهم: '.$share['share'].'٪',
                ]);
            }

            foreach ($data['monthlySales'] as $month) {
                fputcsv($handle, ['فروش ماه‌به‌ماه', $month['label'], number_format($month['value'], 0, '.', ''), $month['tooltip']]);
            }

            foreach ($data['monthlySubscriptions'] as $month) {
                fputcsv($handle, ['درآمد اشتراک ماه‌به‌ماه', $month['label'], number_format($month['value'], 0, '.', ''), $month['tooltip']]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Build the financial report data for the active date filters.
     *
     * @return array<string, mixed>
     */
    private function reportData(Request $request): array
    {
        $fromDate = JalaliDate::parse((string) $request->query('from', ''));
        $toDate = JalaliDate::parse((string) $request->query('to', ''));

        if ($fromDate !== null && $toDate !== null && $fromDate->greaterThan($toDate)) {
            [$fromDate, $toDate] = [$toDate, $fromDate];
        }

        $endMonth = ($toDate ?? now())->copy()->startOfMonth();
        $startMonth = $fromDate !== null
            ? $fromDate->copy()->startOfMonth()
            : $endMonth->copy()->subMonths(11);

        if ($startMonth->greaterThan($endMonth)) {
            $startMonth = $endMonth->copy()->subMonths(11);
        }

        if ($startMonth->diffInMonths($endMonth) > 23) {
            $startMonth = $endMonth->copy()->subMonths(23);
        }

        $rangeStart = $startMonth->copy();
        $rangeEnd = $endMonth->copy()->endOfMonth();

        $months = [];
        $monthKeys = [];
        $cursor = $startMonth->copy();

        while ($cursor->lessThanOrEqualTo($endMonth)) {
            $key = $cursor->format('Y-m');
            $months[] = [
                'key' => $key,
                'label' => JalaliDate::format($cursor, '{M} {Y}'),
                'tooltip' => JalaliDate::format($cursor, '{Y}/{m}'),
            ];
            $monthKeys[] = $key;
            $cursor->addMonth();
        }

        $salesTotals = Invoice::query()
            ->where('type', InvoiceType::Sell)
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->get(['total_amount', 'created_at'])
            ->groupBy(fn (Invoice $invoice): string => $invoice->created_at?->format('Y-m') ?? '')
            ->map(fn (Collection $group): float => (float) $group->sum('total_amount'));

        $subscriptionTotals = SubscriptionPayment::query()
            ->where('status', SubscriptionPayment::STATUS_PAID)
            ->whereBetween('paid_at', [$rangeStart, $rangeEnd])
            ->get(['amount', 'paid_at'])
            ->groupBy(fn (SubscriptionPayment $payment): string => $payment->paid_at?->format('Y-m') ?? '')
            ->map(fn (Collection $group): float => (float) $group->sum('amount'));

        $monthlySales = [];
        $monthlySubscriptions = [];

        foreach ($months as $month) {
            $monthlySales[] = [
                'label' => $month['label'],
                'tooltip' => $month['tooltip'],
                'value' => (float) ($salesTotals[$month['key']] ?? 0),
            ];
            $monthlySubscriptions[] = [
                'label' => $month['label'],
                'tooltip' => $month['tooltip'],
                'value' => (float) ($subscriptionTotals[$month['key']] ?? 0),
            ];
        }

        $totalStores = Store::query()->count();
        $planShares = [];

        foreach (StorePlan::cases() as $plan) {
            $storeCount = Store::query()->where('plan', $plan)->count();
            $planShares[] = [
                'plan' => $plan,
                'stores' => $storeCount,
                'share' => $totalStores > 0 ? (int) round($storeCount / $totalStores * 100) : 0,
                'sales' => (float) Invoice::query()
                    ->where('type', InvoiceType::Sell)
                    ->whereBetween('created_at', [$rangeStart, $rangeEnd])
                    ->whereHas('store', fn ($query) => $query->where('plan', $plan->value))
                    ->sum('total_amount'),
            ];
        }

        $from = $fromDate !== null ? JalaliDate::format($fromDate, '{Y}/{m}/{d}') : '';
        $to = $toDate !== null ? JalaliDate::format($toDate, '{Y}/{m}/{d}') : '';
        $salesTotal = (float) $salesTotals->sum();
        $subscriptionTotal = (float) $subscriptionTotals->sum();
        $fromLabel = $from !== '' ? $from : JalaliDate::format($startMonth, '{Y}/{m}/{d}');
        $toLabel = $to !== '' ? $to : JalaliDate::format($endMonth->copy()->endOfMonth(), '{Y}/{m}/{d}');

        return [
            'monthlySales' => $monthlySales,
            'monthlySubscriptions' => $monthlySubscriptions,
            'planShares' => $planShares,
            'totalStores' => $totalStores,
            'salesTotal' => $salesTotal,
            'subscriptionTotal' => $subscriptionTotal,
            'monthlySalesTotal' => $salesTotal,
            'monthlySubscriptionTotal' => $subscriptionTotal,
            'from' => $from,
            'to' => $to,
            'periodLabel' => 'از '.$fromLabel.' تا '.$toLabel,
        ];
    }
}
