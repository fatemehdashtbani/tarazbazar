<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Concerns\ResolvesCurrentStore;
use App\Http\Controllers\Controller;
use App\Models\SubscriptionPayment;
use App\Services\AuditLogger;
use App\Services\ProPaymentService;
use App\Support\PlanSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;

class UpgradeController extends Controller
{
    use ResolvesCurrentStore;

    /**
     * Show the online Pro upgrade page of the current store.
     */
    public function index(Request $request, PlanSettings $settings): View
    {
        $store = $this->currentStore($request);

        return view('seller.upgrade', [
            'store' => $store,
            'priceToman' => $settings->proAnnualPriceToman(),
            'payments' => SubscriptionPayment::query()
                ->where('store_id', $store->getKey())
                ->latest('id')
                ->limit(10)
                ->get(),
        ]);
    }

    /**
     * Start an online Pro payment and redirect the seller to the gateway.
     */
    public function checkout(Request $request, ProPaymentService $payments): SymfonyRedirectResponse|RedirectResponse
    {
        $couponCode = strtoupper(trim((string) $request->input('coupon_code', '')));
        $request->merge(['coupon_code' => $couponCode !== '' ? $couponCode : null]);

        $data = $request->validate([
            'coupon_code' => ['nullable', 'string', 'max:50'],
        ], [
            'coupon_code.max' => 'کد تخفیف نباید بیشتر از ۵۰ نویسه باشد.',
        ]);

        $store = $this->currentStore($request);
        $result = $payments->start($store, $data['coupon_code'] ?? null, $request->user());

        return redirect()->away($result['redirect_url']);
    }

    /**
     * Handle the gateway callback, verify the payment and activate Pro.
     */
    public function callback(Request $request, ProPaymentService $payments, AuditLogger $audit): RedirectResponse
    {
        $authority = trim((string) $request->query('Authority', ''));
        $status = trim((string) $request->query('Status', ''));
        $payment = $authority !== ''
            ? SubscriptionPayment::query()->where('authority', $authority)->first()
            : null;

        abort_if($payment === null, 404);

        $store = $this->currentStore($request);
        abort_unless((int) $payment->store_id === (int) $store->getKey(), 403);

        $result = $payments->verify($payment, $authority, $status);

        if (! $result['success']) {
            return redirect()
                ->route('seller.upgrade.index')
                ->withErrors(['payment' => $result['message']]);
        }

        return redirect()
            ->route('seller.upgrade.index')
            ->with('status', $result['message']);
    }
}
