<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PlanResource;
use App\Enums\StorePlan;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Store;
use App\Models\SubscriptionPayment;
use App\Services\AuditLogger;
use App\Support\PlanSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PlanController extends Controller
{
    /**
     * Display plan limits, trial tools, payments and coupons.
     */
    public function index(PlanSettings $settings): View
    {
        return view('admin.plans.index', [
            'limits' => $settings->limits(),
            'priceToman' => $settings->proAnnualPriceToman(),
            'resources' => PlanResource::cases(),
            'stores' => Store::query()->orderBy('name')->get(['id', 'name', 'plan', 'pro_expires_at']),
            'expiring' => Store::query()
                ->where('plan', StorePlan::Pro)
                ->whereNotNull('pro_expires_at')
                ->orderBy('pro_expires_at')
                ->get(),
            'coupons' => Coupon::query()->latest()->get(),
            'payments' => SubscriptionPayment::query()
                ->with(['store', 'coupon'])
                ->latest('paid_at')
                ->limit(10)
                ->get(),
        ]);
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

        $priceToman = (int) $data['price_toman'];

        $settings->updateLimits($limits);
        $settings->updateProAnnualPriceRial($priceToman * 10);

        $audit->record(null, $request->user(), 'plan.limits.updated', null, [
            'limits' => $limits,
            'price_toman' => $priceToman,
        ]);

        return redirect()
            ->route('admin.plans.index')
            ->with('status', 'تنظیمات پلن‌ها ذخیره شد.');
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
     * Record a Pro subscription payment and extend the store subscription.
     */
    public function recordPayment(Request $request, AuditLogger $audit): RedirectResponse
    {
        $couponCode = strtoupper(trim((string) $request->input('coupon_code', '')));
        $request->merge(['coupon_code' => $couponCode !== '' ? $couponCode : null]);

        $data = $request->validate([
            'store_id' => ['required', 'integer', 'exists:stores,id'],
            'amount' => ['required', 'integer', 'min:1'],
            'paid_at' => ['nullable', 'date'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'note' => ['nullable', 'string', 'max:255'],
        ], [
            'store_id.required' => 'فروشگاه را انتخاب کنید.',
            'store_id.exists' => 'فروشگاه انتخاب‌شده پیدا نشد.',
            'amount.required' => 'مبلغ پرداخت را وارد کنید.',
            'amount.min' => 'مبلغ پرداخت باید بیشتر از صفر باشد.',
        ]);

        $store = Store::query()->findOrFail($data['store_id']);
        $paidAt = filled($data['paid_at'] ?? null) ? Carbon::parse($data['paid_at']) : now();
        $expiresAt = $paidAt->copy()->addYear();

        $payment = DB::transaction(function () use ($data, $store, $paidAt, $expiresAt, $request): SubscriptionPayment {
            $coupon = null;

            if (filled($data['coupon_code'] ?? null)) {
                $coupon = Coupon::query()
                    ->where('code', $data['coupon_code'])
                    ->lockForUpdate()
                    ->first();

                if ($coupon === null) {
                    throw ValidationException::withMessages(['coupon_code' => 'کد تخفیف پیدا نشد.']);
                }

                if (! $coupon->is_usable) {
                    throw ValidationException::withMessages(['coupon_code' => 'کد تخفیف غیرفعال، منقضی شده یا ظرفیت استفاده آن پر شده است.']);
                }
            }

            $amount = (int) $data['amount'];
            $discount = $coupon !== null ? (int) round($amount * $coupon->percent / 100) : 0;

            $payment = SubscriptionPayment::query()->create([
                'store_id' => $store->getKey(),
                'coupon_id' => $coupon?->getKey(),
                'amount' => max(0, $amount - $discount),
                'discount_amount' => $discount,
                'paid_at' => $paidAt,
                'note' => $data['note'] ?? null,
                'recorded_by' => $request->user()->getKey(),
            ]);

            if ($coupon !== null) {
                $coupon->increment('used_count');
            }

            $store->update([
                'plan' => StorePlan::Pro,
                'pro_expires_at' => $expiresAt,
            ]);

            return $payment;
        });

        $audit->record($store, $request->user(), 'subscription.payment.recorded', $payment, [
            'amount' => (int) $payment->amount,
            'discount_amount' => (int) $payment->discount_amount,
            'coupon_code' => $payment->coupon?->code,
            'paid_at' => $paidAt->toDateTimeString(),
            'expires_at' => $expiresAt->toDateTimeString(),
        ]);

        return redirect()
            ->route('admin.plans.index')
            ->with('status', 'پرداخت اشتراک ثبت شد و پلن فروشگاه ویژه شد.');
    }

    /**
     * Create a discount coupon for the Pro subscription.
     */
    public function storeCoupon(Request $request, AuditLogger $audit): RedirectResponse
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
        ]);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9_-]+$/', 'unique:coupons,code'],
            'percent' => ['required', 'integer', 'min:1', 'max:100'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
        ], [
            'code.required' => 'کد تخفیف را وارد کنید.',
            'code.regex' => 'کد تخفیف فقط می‌تواند حروف انگلیسی، عدد، خط تیره و زیرخط باشد.',
            'code.unique' => 'این کد تخفیف قبلا ثبت شده است.',
            'percent.required' => 'درصد تخفیف را وارد کنید.',
            'percent.min' => 'درصد تخفیف باید بین ۱ تا ۱۰۰ باشد.',
            'percent.max' => 'درصد تخفیف باید بین ۱ تا ۱۰۰ باشد.',
        ]);

        $coupon = Coupon::query()->create([
            'code' => $data['code'],
            'percent' => (int) $data['percent'],
            'max_uses' => isset($data['max_uses']) ? (int) $data['max_uses'] : null,
            'expires_at' => filled($data['expires_at'] ?? null) ? Carbon::parse($data['expires_at'])->endOfDay() : null,
            'is_active' => true,
        ]);

        $audit->record(null, $request->user(), 'coupon.created', $coupon, [
            'code' => $coupon->code,
            'percent' => $coupon->percent,
        ]);

        return redirect()
            ->route('admin.plans.index')
            ->with('status', 'کد تخفیف ثبت شد.');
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
}
