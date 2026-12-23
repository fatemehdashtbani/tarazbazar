<?php

namespace App\Models;

use App\Enums\StorePlan;
use App\Enums\StoreRole;
use App\Enums\StoreStatus;
use App\Enums\SupportTicketStatus;
use App\Support\JalaliDate;
use App\Support\PersianDigits;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['store_id', 'actor_id', 'action', 'subject_type', 'subject_id', 'meta'])]
class AuditLog extends Model
{
    /**
     * Audit rows never change after they are written.
     */
    public const UPDATED_AT = null;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'meta' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Store, $this>
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    /**
     * Get the Persian label of the recorded action.
     */
    public function actionLabel(): string
    {
        return match ($this->action) {
            'member.added' => 'افزودن عضو',
            'member.role_changed' => 'تغییر نقش عضو',
            'member.removed' => 'حذف عضو',
            'member.suspended' => 'تعلیق حساب عضو',
            'member.activated' => 'رفع تعلیق حساب عضو',
            'member.password_forced' => 'اجبار عضو به تغییر رمز عبور',
            'store.status.updated' => 'تغییر وضعیت فروشگاه',
            'store.plan.updated' => 'تغییر پلن فروشگاه',
            'store.slug.updated' => 'تغییر نشانی سایت',
            'store.deleted' => 'حذف فروشگاه',
            'store.entered' => 'ورود مدیر به پنل فروشگاه',
            'store.left' => 'خروج مدیر از پنل فروشگاه',
            'store.trial.activated' => 'فعال‌سازی دوره آزمایشی Pro',
            'store.plan.expired' => 'پایان خودکار اشتراک Pro',
            'store.pro.expiry_warning_sent' => 'هشدار نزدیک شدن پایان اشتراک Pro',
            'admin.created' => 'افزودن مدیر جدید',
            'admin.two_factor.enabled' => 'فعال‌سازی ورود دومرحله‌ای',
            'admin.two_factor.disabled' => 'غیرفعال‌سازی ورود دومرحله‌ای',
            'auth.two_factor_failed' => 'کد ورود دومرحله‌ای نادرست',
            'auth.two_factor_passed' => 'تایید ورود دومرحله‌ای',
            'plan.payment_gateway.updated' => 'ویرایش تنظیمات درگاه پرداخت',
            'admin.updated' => 'ویرایش مدیر',
            'admin.password_reset' => 'بازنشانی رمز مدیر',
            'admin.deleted' => 'حذف مدیر',
            'admin.profile.updated' => 'ویرایش پروفایل مدیر',
            'subscription.payment.recorded' => 'ثبت پرداخت اشتراک',
            'subscription.payment.started' => 'شروع پرداخت آنلاین اشتراک',
            'subscription.payment.paid' => 'پرداخت موفق اشتراک Pro',
            'subscription.payment.failed' => 'پرداخت ناموفق اشتراک Pro',
            'plan.limits.updated' => 'ویرایش محدودیت‌های پلن',
            'plan.price.updated' => 'ویرایش قیمت پلن Pro',
            'coupon.created' => 'تعریف کد تخفیف',
            'coupon.updated' => 'ویرایش کد تخفیف',
            'coupon.deleted' => 'حذف کد تخفیف',
            'coupon.toggled' => 'تغییر وضعیت کد تخفیف',
            'testimonial.approved' => 'تایید نظر مشتری',
            'testimonial.rejected' => 'رد نظر مشتری',
            'support.ticket.updated' => 'به‌روزرسانی تیکت پشتیبانی',
            'auth.login_failed' => 'تلاش ناموفق ورود',
            'auth.login_blocked' => 'ورود حساب مسدود',
            'access.denied' => 'دسترسی غیرمجاز',
            'user.password.changed' => 'تغییر رمز عبور',
            'system.cache_cleared' => 'پاک‌سازی کش',
            'system.backup_run' => 'اجرای بکاپ',
            default => $this->action,
        };
    }

    /**
     * Get a short Persian summary of the recorded details.
     */
    public function details(): string
    {
        $meta = $this->meta ?? [];

        return match ($this->action) {
            'member.added', 'member.removed' => StoreRole::tryFrom((string) ($meta['role'] ?? ''))?->label() ?? '',
            'member.role_changed' => sprintf(
                'از %s به %s',
                StoreRole::tryFrom((string) ($meta['from'] ?? ''))?->label() ?? '—',
                StoreRole::tryFrom((string) ($meta['to'] ?? ''))?->label() ?? '—',
            ),
            'member.suspended', 'member.activated', 'member.password_forced' => (string) ($meta['user_name'] ?? ''),
            'store.status.updated' => $this->withReason(sprintf(
                'از %s به %s',
                StoreStatus::tryFrom((string) ($meta['from'] ?? ''))?->label() ?? '—',
                StoreStatus::tryFrom((string) ($meta['to'] ?? ''))?->label() ?? '—',
            ), $meta),
            'store.plan.updated' => sprintf(
                'از %s به %s',
                StorePlan::tryFrom((string) ($meta['from'] ?? ''))?->label() ?? '—',
                StorePlan::tryFrom((string) ($meta['to'] ?? ''))?->label() ?? '—',
            ),
            'store.slug.updated' => sprintf(
                'از %s به %s',
                (string) ($meta['from'] ?? '—'),
                (string) ($meta['to'] ?? '—'),
            ),
            'store.deleted' => $this->withReason((string) ($meta['store_name'] ?? ''), $meta),
            'store.trial.activated' => sprintf(
                'دوره آزمایشی %s روزه',
                PersianDigits::of((string) ($meta['days'] ?? 14)),
            ),
            'store.plan.expired' => 'از ویژه به رایگان — پایان اشتراک',
            'store.pro.expiry_warning_sent' => sprintf(
                'ایمیل به: %s — انقضا: %s',
                implode('، ', (array) ($meta['emails'] ?? [])),
                filled($meta['expires_at'] ?? null) ? JalaliDate::format((string) $meta['expires_at'], '{Y}/{m}/{d}') : '—',
            ),
            'admin.created', 'admin.password_reset', 'admin.deleted' => (string) ($meta['email'] ?? ''),
            'admin.updated' => $this->adminUpdateDetails($meta),
            'admin.profile.updated' => is_array($meta['fields'] ?? null)
                ? implode('، ', $meta['fields'])
                : '',
            'subscription.payment.recorded', 'subscription.payment.started' => sprintf(
                '%s تومان%s',
                number_format((float) ($meta['amount'] ?? 0)),
                filled($meta['coupon_code'] ?? null) ? ' — کد تخفیف: '.$meta['coupon_code'] : '',
            ),
            'subscription.payment.paid' => sprintf(
                '%s تومان%s',
                number_format((float) ($meta['amount'] ?? 0)),
                filled($meta['reference_id'] ?? null) ? ' — کد پیگیری: '.$meta['reference_id'] : '',
            ),
            'subscription.payment.failed' => $this->withReason(sprintf(
                '%s تومان',
                number_format((float) ($meta['amount'] ?? 0)),
            ), $meta),
            'plan.limits.updated' => 'محدودیت‌های پلن‌ها ذخیره شد.',
            'plan.price.updated' => sprintf(
                'از %s به %s تومان',
                number_format((float) ($meta['old_price_toman'] ?? 0)),
                number_format((float) ($meta['new_price_toman'] ?? 0)),
            ),
            'coupon.created', 'coupon.updated', 'coupon.deleted', 'coupon.toggled' => sprintf(
                '%s — %s٪',
                (string) ($meta['code'] ?? ''),
                PersianDigits::of((string) ($meta['percent'] ?? '')),
            ),
            'testimonial.approved', 'testimonial.rejected' => (string) ($meta['author_name'] ?? ''),
            'support.ticket.updated' => sprintf(
                'وضعیت: %s%s',
                SupportTicketStatus::tryFrom((string) ($meta['status'] ?? ''))?->label() ?? '—',
                ($meta['replied'] ?? false) ? ' — پاسخ ثبت شد' : '',
            ),
            'auth.login_failed', 'auth.login_blocked' => trim(sprintf(
                '%s%s',
                (string) ($meta['email'] ?? ''),
                isset($meta['ip']) ? ' — IP: '.$meta['ip'] : '',
            )),
            'access.denied' => trim(sprintf(
                '%s %s%s',
                (string) ($meta['method'] ?? ''),
                (string) ($meta['path'] ?? ''),
                isset($meta['ip']) ? ' — IP: '.$meta['ip'] : '',
            )),
            'system.backup_run' => (string) ($meta['filename'] ?? ''),
            default => '',
        };
    }

    /**
     * Describe which admin profile fields changed.
     *
     * @param  array<string, mixed>  $meta
     */
    private function adminUpdateDetails(array $meta): string
    {
        $labels = [
            'name' => 'نام',
            'phone' => 'شماره تماس',
            'email' => 'ایمیل',
            'access_level' => 'سطح دسترسی',
        ];

        $fields = is_array($meta['fields'] ?? null) ? $meta['fields'] : [];
        $changed = array_values(array_filter(array_map(
            fn (mixed $field): ?string => $labels[(string) $field] ?? null,
            $fields,
        )));

        if ($changed === []) {
            return (string) ($meta['email'] ?? '');
        }

        return 'تغییر: '.implode('، ', $changed);
    }

    /**
     * Append the reason to a detail text when the admin entered one.
     *
     * @param  array<string, mixed>  $meta
     */
    private function withReason(string $text, array $meta): string
    {
        $reason = trim((string) ($meta['reason'] ?? ''));

        return $reason === '' ? $text : $text.' — دلیل: '.$reason;
    }
}
