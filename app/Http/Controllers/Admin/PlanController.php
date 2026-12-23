<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PlanResource;
use App\Enums\StorePlan;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\PlanPriceHistory;
use App\Models\Store;
use App\Models\SubscriptionPayment;
use App\Services\AuditLogger;
use App\Support\JalaliDate;
use App\Support\PaymentSettings;
use App\Support\PlanSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PlanController extends Controller
{
    /**
     * Display plan limits, trial tools, payments, price history and coupons.
     */
    public function index(PlanSettings $settings, PaymentSettings $paymentSettings): View
    {
        $merchantId = $paymentSettings->merchantId();

        return view('admin.plans.index', [
            'limits' => $settings->limits(),
            'priceToman' => $settings->proAnnualPriceToman(),
            'paymentGateway' => [
                'merchant_id' => $merchantId ?? '',
                'sandbox' => $paymentSettings->sandbox(),
                'configured' => $merchantId !== null,
            ],
            'resources' => PlanResource::cases(),
            'stores' => Store::query()->orderBy('name')->get(['id', 'name', 'plan', 'pro_expires_at']),
            'expiring' => Store::query()
                ->where('plan', StorePlan::Pro)
                ->whereNotNull('pro_expires_at')
                ->orderBy('pro_expires_at')
                ->get(),
            'coupons' => Coupon::query()->latest()->get(),
            'priceHistory' => PlanPriceHistory::query()->with('user')->latest('id')->limit(20)->get(),
            'payments' => SubscriptionPayment::query()
                ->with(['store', 'coupon'])
                ->latest('paid_at')
                ->limit(10)
                ->get(),
        ]);
    }

    /**
     * Download every recorded Pro subscription payment as a CSV file.
     */
    public function exportPayments(): StreamedResponse
    {
        $payments = SubscriptionPayment::query()
            ->with(['store', 'coupon', 'recorder'])
            ->latest('paid_at')
            ->get();

        $filename = 'subscription-payments-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($payments): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['شناسه', 'فروشگاه', 'مبلغ (تومان)', 'تخفیف (تومان)', 'کد تخفیف', 'تاریخ پرداخت', 'وضعیت', 'درگاه', 'کد پیگیری درگاه', 'توضیح', 'ثبت‌کننده'], ',', '"', '');

            foreach ($payments as $payment) {
                fputcsv($handle, [
                    $payment->id,
                    $payment->store?->name ?? '',
                    number_format((float) $payment->amount, 0, '.', ''),
                    number_format((float) $payment->discount_amount, 0, '.', ''),
                    $payment->coupon?->code ?? '',
                    $payment->paid_at !== null ? JalaliDate::format($payment->paid_at, '{Y}/{m}/{d}') : '',
                    $payment->status,
                    $payment->gateway ?? '',
                    $payment->reference_id ?? '',
                    $payment->note ?? '',
                    $payment->recorder?->name ?? '',
                ], ',', '"', '');
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Save the plan limits and annual Pro price.
     */
    public function updateSettings(Request $request, PlanSettings $settings, AuditLogger $audit): RedirectResponse
    {
        $rules = [
            'price_toman' => ['required', 'integer', 'min:0', 'max:1000000000'],
        ];

        foreach (StorePlan::cases() as $plan) {
            foreach (PlanResource::cases() as $resource) {
                $rules["limits.{$plan->value}.{$resource->value}"] = ['nullable', 'integer', 'min:0', 'max:1000000'];
            }
        }

        $data = $request->validate($rules, [
            'price_toman.required' => 'قیمت سالانه Pro را وارد کنید.',
            'price_toman.integer' => 'قیمت سالانه Pro باید عدد باشد.',
            'price_toman.min' => 'قیمت سالانه Pro نمی‌تواند منفی باشد.',
            'limits.*.*.integer' => 'محدودیت‌ها باید عدد صحیح باشند.',
            'limits.*.*.min' => 'محدودیت نمی‌تواند منفی باشد.',
        ]);

        $limits = [];

        foreach (StorePlan::cases() as $plan) {
            foreach (PlanResource::cases() as $resource) {
                $value = $data['limits'][$plan->value][$resource->value] ?? null;
                $limits[$plan->value][$resource->value] = $value === null || $value === '' ? null : (int) $value;
            }
        }

        $oldPriceRial = $settings->proAnnualPriceRial();
        $priceToman = (int) $data['price_toman'];
        $newPriceRial = $priceToman * 10;

        $settings->updateLimits($limits);
        $settings->updateProAnnualPriceRial($newPriceRial);

        $audit->record(null, $request->user(), 'plan.limits.updated', null, [
            'limits' => $limits,
            'price_toman' => $priceToman,
        ]);

        if ($oldPriceRial !== $newPriceRial) {
            $history = PlanPriceHistory::query()->create([
                'plan' => StorePlan::Pro->value,
                'old_price_rial' => $oldPriceRial,
                'new_price_rial' => $newPriceRial,
                'changed_by' => $request->user()->getKey(),
            ]);

            $audit->record(null, $request->user(), 'plan.price.updated', $history, [
                'old_price_toman' => intdiv($oldPriceRial, 10),
                'new_price_toman' => $priceToman,
            ]);
        }

        return redirect()
            ->route('admin.plans.index')
            ->with('status', 'تنظیمات پلن‌ها ذخیره شد.');
    }

    /**
     * Save the online payment gateway settings shown on the plans page.
     */
    public function updatePaymentGateway(Request $request, PaymentSettings $settings, AuditLogger $audit): RedirectResponse
    {
        $request->merge([
            'merchant_id' => trim((string) $request->input('merchant_id')),
        ]);

        $data = $request->validate([
            'merchant_id' => ['nullable', 'string', 'max:64', 'regex:/^[A-Za-z0-9-]+$/'],
            'sandbox' => ['nullable', 'boolean'],
        ], [
            'merchant_id.max' => 'شناسه پذیرنده نباید بیشتر از ۶۴ نویسه باشد.',
            'merchant_id.regex' => 'شناسه پذیرنده فقط می‌تواند شامل حروف انگلیسی، عدد و خط تیره باشد.',
        ]);

        $merchantId = filled($data['merchant_id'] ?? null) ? (string) $data['merchant_id'] : null;
        $sandbox = $request->boolean('sandbox');

        $settings->update($merchantId, $sandbox);

        $audit->record(null, $request->user(), 'plan.payment_gateway.updated', null, [
            'configured' => $merchantId !== null,
            'sandbox' => $sandbox,
        ]);

        return redirect()
            ->route('admin.plans.index')
            ->with('status', 'تنظیمات درگاه پرداخت ذخیره شد.');
    }

    /**
     * Activate a 14-day Pro trial for one store.
     */
    public function activateTrial(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'store_id' => ['required', 'integer', 'exists:stores,id'],
        ], [
            'store_id.required' => 'فروشگاه را انتخاب کنید.',
            'store_id.exists' => 'فروشگاه انتخاب‌شده پیدا نشد.',
        ]);

        $store = Store::query()->findOrFail($data['store_id']);
        $expiresAt = now()->addDays(14);

        $store->update([
            'plan' => StorePlan::Pro,
            'pro_expires_at' => $expiresAt,
            'pro_expiry_warned_at' => null,
        ]);

        $audit->record($store, $request->user(), 'store.trial.activated', $store, [
            'days' => 14,
            'expires_at' => $expiresAt->toDateTimeString(),
        ]);

        return redirect()
            ->route('admin.plans.index')
            ->with('status', 'دوره آزمایشی ۱۴ روزه Pro برای فروشگاه فعال شد.');
    }

    /**
     * Create a discount coupon for the Pro subscription.
     */
    public function storeCoupon(Request $request, AuditLogger $audit): RedirectResponse
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
        ]);
        $this->normalizeCouponExpiry($request);

        $data = $request->validate($this->couponRules(), $this->couponMessages());

        $coupon = Coupon::query()->create($this->couponAttributes($data) + ['is_active' => true]);

        $audit->record(null, $request->user(), 'coupon.created', $coupon, [
            'code' => $coupon->code,
            'percent' => $coupon->percent,
        ]);

        return redirect()
            ->route('admin.plans.index')
            ->with('status', 'کد تخفیف ثبت شد.');
    }

    /**
     * Show the form for editing one coupon.
     */
    public function editCoupon(Coupon $coupon): View
    {
        return view('admin.plans.coupon-edit', [
            'coupon' => $coupon,
        ]);
    }

    /**
     * Update one coupon.
     */
    public function updateCoupon(Request $request, Coupon $coupon, AuditLogger $audit): RedirectResponse
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
        ]);
        $this->normalizeCouponExpiry($request);

        $data = $request->validate($this->couponRules($coupon), $this->couponMessages());

        $coupon->update($this->couponAttributes($data));

        $audit->record(null, $request->user(), 'coupon.updated', $coupon, [
            'code' => $coupon->code,
            'percent' => $coupon->percent,
        ]);

        return redirect()
            ->route('admin.plans.index')
            ->with('status', 'کد تخفیف به‌روزرسانی شد.');
    }

    /**
     * Delete one coupon. Past payments keep their discount amount.
     */
    public function destroyCoupon(Request $request, Coupon $coupon, AuditLogger $audit): RedirectResponse
    {
        $meta = [
            'code' => $coupon->code,
            'percent' => $coupon->percent,
        ];

        $coupon->delete();

        $audit->record(null, $request->user(), 'coupon.deleted', null, $meta);

        return redirect()
            ->route('admin.plans.index')
            ->with('status', 'کد تخفیف حذف شد.');
    }

    /**
     * Enable or disable a discount coupon.
     */
    public function toggleCoupon(Request $request, Coupon $coupon, AuditLogger $audit): RedirectResponse
    {
        $coupon->update(['is_active' => ! $coupon->is_active]);

        $audit->record(null, $request->user(), 'coupon.toggled', $coupon, [
            'code' => $coupon->code,
            'percent' => $coupon->percent,
            'active' => $coupon->is_active,
        ]);

        return redirect()
            ->route('admin.plans.index')
            ->with('status', $coupon->is_active ? 'کد تخفیف فعال شد.' : 'کد تخفیف غیرفعال شد.');
    }

    /**
     * Build the saved coupon fields from validated input.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function couponAttributes(array $data): array
    {
        return [
            'code' => $data['code'],
            'percent' => (int) $data['percent'],
            'max_uses' => isset($data['max_uses']) ? (int) $data['max_uses'] : null,
            'expires_at' => filled($data['expires_at'] ?? null) ? Carbon::parse($data['expires_at'])->endOfDay() : null,
        ];
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function couponRules(?Coupon $coupon = null): array
    {
        return [
            'code' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('coupons', 'code')->ignore($coupon?->getKey())],
            'percent' => ['required', 'integer', 'min:1', 'max:100'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function couponMessages(): array
    {
        return [
            'code.required' => 'کد تخفیف را وارد کنید.',
            'code.regex' => 'کد تخفیف فقط می‌تواند حروف انگلیسی، عدد، خط تیره و زیرخط باشد.',
            'code.unique' => 'این کد تخفیف قبلا ثبت شده است.',
            'percent.required' => 'درصد تخفیف را وارد کنید.',
            'percent.min' => 'درصد تخفیف باید بین ۱ تا ۱۰۰ باشد.',
            'percent.max' => 'درصد تخفیف باید بین ۱ تا ۱۰۰ باشد.',
            'expires_at.date' => 'تاریخ انقضا معتبر نیست؛ تاریخ شمسی مانند ۱۴۰۵/۱۰/۱۰ وارد کنید.',
        ];
    }

    /**
     * Convert a Solar Hijri or Gregorian expiry input to Y-m-d before validation.
     */
    private function normalizeCouponExpiry(Request $request): void
    {
        if (! $request->exists('expires_at')) {
            return;
        }

        $value = $request->input('expires_at');

        if (blank($value)) {
            $request->merge(['expires_at' => null]);

            return;
        }

        $date = JalaliDate::parse((string) $value);

        if ($date !== null) {
            $request->merge(['expires_at' => $date->format('Y-m-d')]);
        }
    }
}
