<?php

namespace App\Services;

use App\Enums\StorePlan;
use App\Models\Coupon;
use App\Models\Store;
use App\Models\SubscriptionPayment;
use App\Models\User;
use App\Services\PaymentGateway\PaymentGatewayException;
use App\Services\PaymentGateway\ZarinpalGateway;
use App\Support\PlanSettings;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class ProPaymentService
{
    public function __construct(
        private readonly PlanSettings $settings,
        private readonly ZarinpalGateway $gateway,
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Create a pending Pro payment and return the gateway redirect URL.
     *
     * @return array{payment: SubscriptionPayment, redirect_url: string}
     *
     * @throws ValidationException
     */
    public function start(Store $store, ?string $couponCode, User $actor): array
    {
        $priceToman = $this->settings->proAnnualPriceToman();

        if ($priceToman <= 0) {
            throw ValidationException::withMessages([
                'payment' => 'قیمت پلن Pro تنظیم نشده است.',
            ]);
        }

        $coupon = null;

        if (filled($couponCode)) {
            $coupon = Coupon::query()->where('code', $couponCode)->first();

            if ($coupon === null) {
                throw ValidationException::withMessages(['coupon_code' => 'کد تخفیف پیدا نشد.']);
            }

            if (! $coupon->is_usable) {
                throw ValidationException::withMessages(['coupon_code' => 'کد تخفیف غیرفعال، منقضی شده یا ظرفیت استفاده آن پر شده است.']);
            }
        }

        $discountToman = $coupon !== null ? (int) round($priceToman * $coupon->percent / 100) : 0;
        $amountToman = max(0, $priceToman - $discountToman);

        $payment = SubscriptionPayment::query()->create([
            'store_id' => $store->getKey(),
            'coupon_id' => $coupon?->getKey(),
            'status' => SubscriptionPayment::STATUS_PENDING,
            'gateway' => 'zarinpal',
            'amount' => $amountToman,
            'discount_amount' => $discountToman,
            'paid_at' => null,
            'note' => 'پرداخت آنلاین اشتراک Pro',
            'recorded_by' => null,
        ]);

        try {
            $result = $this->gateway->request(
                $amountToman * 10,
                'ارتقای اشتراک Pro فروشگاه '.$store->name,
                route('seller.upgrade.callback'),
                $actor->phone,
                $actor->email,
            );
        } catch (Throwable $exception) {
            $payment->update([
                'status' => SubscriptionPayment::STATUS_FAILED,
                'note' => 'خطا در اتصال به درگاه: '.$exception->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'payment' => $exception instanceof PaymentGatewayException
                    ? $exception->getMessage()
                    : 'اتصال به درگاه پرداخت انجام نشد. دوباره تلاش کنید.',
            ]);
        }

        $payment->update(['authority' => $result['authority']]);

        $this->audit->record($store, $actor, 'subscription.payment.started', $payment, [
            'amount' => $amountToman,
            'discount_amount' => $discountToman,
            'coupon_code' => $coupon?->code,
            'gateway' => 'zarinpal',
        ]);

        return [
            'payment' => $payment,
            'redirect_url' => $result['redirect_url'],
        ];
    }

    /**
     * Verify the gateway callback and activate or extend Pro when payment is confirmed.
     *
     * @return array{success: bool, message: string}
     */
    public function verify(SubscriptionPayment $payment, string $authority, string $status): array
    {
        if ($payment->status === SubscriptionPayment::STATUS_PAID) {
            return [
                'success' => true,
                'message' => 'این پرداخت قبلا تایید شده و اشتراک Pro فعال است.',
            ];
        }

        if ($status !== 'OK' || $authority === '' || $authority !== $payment->authority) {
            $this->markFailed($payment, 'پرداخت توسط کاربر لغو شد یا نامعتبر بود.');

            return [
                'success' => false,
                'message' => 'پرداخت ناموفق بود یا لغو شد. مبلغی از حساب شما کسر نشده است.',
            ];
        }

        try {
            $verified = $this->gateway->verify((int) $payment->amount * 10, $authority);
        } catch (Throwable $exception) {
            $this->markFailed($payment, 'خطا در تایید پرداخت: '.$exception->getMessage());

            return [
                'success' => false,
                'message' => 'تایید پرداخت ناموفق بود. اگر مبلغ کسر شده است، با پشتیبانی تماس بگیرید.',
            ];
        }

        DB::transaction(function () use ($payment, $verified): void {
            /** @var SubscriptionPayment $locked */
            $locked = SubscriptionPayment::query()->lockForUpdate()->findOrFail($payment->getKey());

            if ($locked->status === SubscriptionPayment::STATUS_PAID) {
                return;
            }

            /** @var Store $store */
            $store = Store::query()->lockForUpdate()->findOrFail($locked->store_id);
            $paidAt = now();
            $base = $store->plan === StorePlan::Pro && $store->pro_expires_at !== null && $store->pro_expires_at->isFuture()
                ? $store->pro_expires_at->copy()
                : $paidAt->copy();
            $expiresAt = $base->addYear();

            $coupon = null;

            if ($locked->coupon_id !== null) {
                $coupon = Coupon::query()->lockForUpdate()->find($locked->coupon_id);

                if ($coupon !== null) {
                    $coupon->increment('used_count');
                }
            }

            $locked->update([
                'status' => SubscriptionPayment::STATUS_PAID,
                'paid_at' => $paidAt,
                'reference_id' => $verified['reference_id'],
            ]);

            $store->update([
                'plan' => StorePlan::Pro,
                'pro_expires_at' => $expiresAt,
                'pro_expiry_warned_at' => null,
            ]);

            $this->audit->record($store, null, 'subscription.payment.paid', $locked, [
                'amount' => (int) $locked->amount,
                'discount_amount' => (int) $locked->discount_amount,
                'coupon_code' => $coupon?->code,
                'gateway' => $locked->gateway,
                'reference_id' => $verified['reference_id'],
                'paid_at' => $paidAt->toDateTimeString(),
                'expires_at' => $expiresAt->toDateTimeString(),
            ]);
        });

        return [
            'success' => true,
            'message' => 'پرداخت با موفقیت انجام شد و اشتراک Pro فروشگاه فعال شد. کد پیگیری: '.$verified['reference_id'],
        ];
    }

    private function markFailed(SubscriptionPayment $payment, string $reason): void
    {
        $payment->update([
            'status' => SubscriptionPayment::STATUS_FAILED,
            'note' => $reason,
        ]);

        $this->audit->record($payment->store, null, 'subscription.payment.failed', $payment, [
            'amount' => (int) $payment->amount,
            'gateway' => $payment->gateway,
            'reason' => $reason,
        ]);
    }
}
