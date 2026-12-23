<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InvoiceType;
use App\Enums\StorePlan;
use App\Enums\StoreStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateStorePlanRequest;
use App\Http\Requests\Admin\UpdateStoreSlugRequest;
use App\Http\Requests\Admin\UpdateStoreStatusRequest;
use App\Models\AuditLog;
use App\Models\Store;
use App\Models\StoreMembership;
use App\Services\AuditLogger;
use App\Services\StoreService;
use App\Support\AdminStoreAccess;
use App\Support\JalaliDate;
use App\Support\SalesDateRange;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StoreController extends Controller
{
    /**
     * Display every detail of the given store for the platform admin.
     */
    public function show(Store $store): View
    {
        $store->loadCount(['products', 'invoices']);

        $salesTotal = (float) $store->invoices()
            ->where('type', InvoiceType::Sell)
            ->sum('total_amount');

        $purchaseTotal = (float) $store->invoices()
            ->where('type', InvoiceType::Buy)
            ->sum('total_amount');

        $sellerChanges = AuditLog::query()
            ->with('actor')
            ->where('store_id', $store->getKey())
            ->whereHas('actor', fn ($query) => $query->where('role', UserRole::Seller))
            ->latest()
            ->limit(20)
            ->get();

        return view('admin.stores.show', [
            'store' => $store,
            'owners' => $store->owners()
                ->with(['user' => fn ($query) => $query->withCount('stores')])
                ->get(),
            'members' => $store->memberships()
                ->with(['user' => fn ($query) => $query->withCount('stores')])
                ->orderBy('id')
                ->get(),
            'sellerChanges' => $sellerChanges,
            'products' => $store->products()->latest()->get(),
            'invoices' => $store->invoices()->latest()->get(),
            'salesTotal' => $salesTotal,
            'purchaseTotal' => $purchaseTotal,
            'profit' => $salesTotal - $purchaseTotal,
        ]);
    }

    /**
     * Suspend or activate the given store.
     */
    public function updateStatus(
        UpdateStoreStatusRequest $request,
        Store $store,
        StoreService $stores,
    ): RedirectResponse {
        $stores->updateStatus(
            $store,
            StoreStatus::from($request->validated('status')),
            $request->user(),
            $request->validated('reason'),
        );

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'وضعیت فروشگاه به‌روزرسانی شد.');
    }

    /**
     * Change the subscription plan of the given store.
     */
    public function updatePlan(
        UpdateStorePlanRequest $request,
        Store $store,
        StoreService $stores,
    ): RedirectResponse {
        $stores->updatePlan($store, StorePlan::from($request->validated('plan')), $request->user());

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'پلن فروشگاه به‌روزرسانی شد.');
    }

    /**
     * Change the public site address (slug) of the given store.
     */
    public function updateSlug(
        UpdateStoreSlugRequest $request,
        Store $store,
        StoreService $stores,
    ): RedirectResponse {
        $stores->updateSlug($store, $request->validated('slug'), $request->user());

        return redirect()
            ->route('admin.stores.show', $store)
            ->with('status', 'نشانی سایت به‌روزرسانی شد.');
    }

    /**
     * Let the admin open the seller panel of the given store for troubleshooting.
     */
    public function enter(Request $request, Store $store, AuditLogger $audit): RedirectResponse
    {
        if ($store->status === StoreStatus::Suspended) {
            return redirect()
                ->route('admin.stores.show', $store)
                ->withErrors(['store' => 'فروشگاه تعلیق‌شده است؛ برای ورود به پنل ابتدا آن را فعال کنید.']);
        }

        AdminStoreAccess::start($request, $request->user(), $store);
        $audit->record($store, $request->user(), 'store.entered');

        return redirect()
            ->route('seller.dashboard')
            ->with('status', 'به پنل فروشگاه «'.$store->name.'» وارد شدید.');
    }

    /**
     * Leave the seller panel that the admin opened.
     */
    public function leave(Request $request, AuditLogger $audit): RedirectResponse
    {
        $store = AdminStoreAccess::activeStore($request);

        AdminStoreAccess::stop($request);

        if ($store !== null) {
            $audit->record($store, $request->user(), 'store.left');

            return redirect()
                ->route('admin.stores.show', $store)
                ->with('status', 'از پنل فروشگاه خارج شدید.');
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'از پنل فروشگاه خارج شدید.');
    }

    /**
     * Suspend or reactivate one member account of the store.
     */
    public function toggleMemberSuspension(
        Request $request,
        Store $store,
        StoreMembership $membership,
        AuditLogger $audit,
    ): RedirectResponse {
        $this->ensureMembershipBelongsToStore($store, $membership);

        $membership->loadMissing('user');
        $user = $membership->user;

        abort_if($user === null, 404);

        $suspending = ! $user->isSuspended();

        $user->forceFill(['suspended_at' => $suspending ? now() : null])->save();

        $audit->record(
            $store,
            $request->user(),
            $suspending ? 'member.suspended' : 'member.activated',
            $membership,
            [
                'user_id' => $user->getKey(),
                'user_name' => $user->name,
                'role' => $membership->role->value,
            ],
        );

        return redirect()
            ->route('admin.stores.show', $store)
            ->with('status', $suspending ? 'حساب عضو تعلیق شد.' : 'تعلیق حساب عضو برداشته شد.');
    }

    /**
     * Force one member of the store to choose a new password on next login.
     */
    public function forcePasswordChange(
        Request $request,
        Store $store,
        StoreMembership $membership,
        AuditLogger $audit,
    ): RedirectResponse {
        $this->ensureMembershipBelongsToStore($store, $membership);

        $membership->loadMissing('user');
        $user = $membership->user;

        abort_if($user === null, 404);

        $user->forceFill(['must_change_password' => true])->save();

        $audit->record($store, $request->user(), 'member.password_forced', $membership, [
            'user_id' => $user->getKey(),
            'user_name' => $user->name,
            'role' => $membership->role->value,
        ]);

        return redirect()
            ->route('admin.stores.show', $store)
            ->with('status', 'کاربر موظف شد در ورود بعدی رمز عبور را تغییر دهد.');
    }

    /**
     * Download the filtered store list as a CSV file that Excel opens.
     */
    public function export(Request $request): StreamedResponse
    {
        $search = trim((string) $request->query('q', ''));
        $plan = StorePlan::tryFrom((string) $request->query('plan', ''))?->value ?? '';
        $status = StoreStatus::tryFrom((string) $request->query('status', ''))?->value ?? '';
        $range = SalesDateRange::normalize($request->query('range', ''));
        $salesFrom = SalesDateRange::from($range);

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
            ->get();

        $filename = 'stores-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($stores): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['شناسه', 'نام فروشگاه', 'نشانی سایت', 'پلن', 'وضعیت', 'محصولات', 'فاکتورها', 'فروش (تومان)', 'تاریخ ثبت'], ',', '"', '');

            foreach ($stores as $store) {
                fputcsv($handle, [
                    $store->id,
                    $store->name,
                    url('/').'/'.$store->slug,
                    $store->plan->label(),
                    $store->status->label(),
                    $store->products_count,
                    $store->invoices_count,
                    number_format((float) ($store->sales_total ?? 0), 0, '.', ''),
                    $store->created_at !== null ? JalaliDate::format($store->created_at, '{Y}/{m}/{d} {H}:{i}') : '',
                ], ',', '"', '');
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Delete the given store when it has no accounting history.
     */
    public function destroy(Request $request, Store $store, StoreService $stores): RedirectResponse
    {
        $stores->delete($store, $request->user(), $request->input('reason'));

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'فروشگاه حذف شد.');
    }

    private function ensureMembershipBelongsToStore(Store $store, StoreMembership $membership): void
    {
        abort_unless((int) $membership->store_id === (int) $store->getKey(), 404);
    }
}
