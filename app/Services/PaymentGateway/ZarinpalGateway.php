<?php

namespace App\Services\PaymentGateway;

use App\Support\PaymentSettings;
use Illuminate\Support\Facades\Http;

class ZarinpalGateway
{
    public function __construct(private readonly PaymentSettings $settings) {}

    /**
     * Create a payment request and get the gateway redirect URL.
     *
     * @return array{authority: string, redirect_url: string}
     *
     * @throws PaymentGatewayException
     */
    public function request(int $amountRial, string $description, string $callbackUrl, ?string $mobile = null, ?string $email = null): array
    {
        $merchantId = $this->requireMerchantId();

        $payload = array_filter([
            'merchant_id' => $merchantId,
            'amount' => $amountRial,
            'callback_url' => $callbackUrl,
            'description' => $description,
            'metadata' => array_filter([
                'mobile' => $mobile,
                'email' => $email,
            ]),
        ], fn (mixed $value): bool => $value !== null && $value !== []);

        $response = Http::acceptJson()
            ->asJson()
            ->timeout(15)
            ->post($this->baseUrl().'/pg/v4/payment/request.json', $payload);

        $data = $response->json('data');
        $code = is_array($data) ? (int) ($data['code'] ?? 0) : 0;
        $authority = is_array($data) ? (string) ($data['authority'] ?? '') : '';

        if (! $response->successful() || $code !== 100 || $authority === '') {
            throw new PaymentGatewayException($this->errorMessage($response->json('errors'), 'درخواست پرداخت در درگاه ناموفق بود.'));
        }

        return [
            'authority' => $authority,
            'redirect_url' => $this->baseUrl().'/pg/StartPay/'.$authority,
        ];
    }

    /**
     * Verify a payment after the gateway callback.
     *
     * @return array{reference_id: string}
     *
     * @throws PaymentGatewayException
     */
    public function verify(int $amountRial, string $authority): array
    {
        $merchantId = $this->requireMerchantId();

        $response = Http::acceptJson()
            ->asJson()
            ->timeout(15)
            ->post($this->baseUrl().'/pg/v4/payment/verify.json', [
                'merchant_id' => $merchantId,
                'amount' => $amountRial,
                'authority' => $authority,
            ]);

        $data = $response->json('data');
        $code = is_array($data) ? (int) ($data['code'] ?? 0) : 0;
        $referenceId = is_array($data) ? (string) ($data['ref_id'] ?? '') : '';

        if (! $response->successful() || ! in_array($code, [100, 101], true)) {
            throw new PaymentGatewayException($this->errorMessage($response->json('errors'), 'تایید پرداخت در درگاه ناموفق بود.'));
        }

        return ['reference_id' => $referenceId];
    }

    private function requireMerchantId(): string
    {
        $merchantId = trim((string) $this->settings->merchantId());

        if ($merchantId === '') {
            throw new PaymentGatewayException(
                'درگاه پرداخت آنلاین تنظیم نشده است. مدیر پلتفرم باید شناسه پذیرنده را در «مدیریت پلن‌ها ← تنظیمات درگاه پرداخت» وارد کند.',
            );
        }

        return $merchantId;
    }

    private function baseUrl(): string
    {
        return $this->settings->sandbox() ? 'https://sandbox.zarinpal.com' : 'https://payment.zarinpal.com';
    }

    /**
     * @param  array<string, mixed>|null  $errors
     */
    private function errorMessage(?array $errors, string $fallback): string
    {
        $message = is_array($errors) ? trim((string) ($errors['message'] ?? '')) : '';

        return $message !== '' ? $fallback.' ('.$message.')' : $fallback;
    }
}
