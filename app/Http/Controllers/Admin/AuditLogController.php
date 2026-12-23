<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Support\JalaliDate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    /**
     * Filter groups for the event report.
     *
     * @var array<string, array{label: string, actions: array<int, string>}>
     */
    private const TYPES = [
        'store' => [
            'label' => 'فروشگاه‌ها',
            'actions' => [
                'store.status.updated',
                'store.plan.updated',
                'store.plan.expired',
                'store.pro.expiry_warning_sent',
                'store.slug.updated',
                'store.deleted',
                'store.entered',
                'store.left',
                'store.trial.activated',
            ],
        ],
        'access' => [
            'label' => 'ورود و دسترسی',
            'actions' => ['auth.login_failed', 'auth.login_blocked', 'auth.two_factor_failed', 'auth.two_factor_passed', 'access.denied', 'admin.permission_denied'],
        ],
        'finance' => [
            'label' => 'پلن و پرداخت',
            'actions' => [
                'subscription.payment.recorded',
                'subscription.payment.started',
                'subscription.payment.paid',
                'subscription.payment.failed',
                'plan.limits.updated',
                'plan.price.updated',
                'plan.payment_gateway.updated',
                'coupon.created',
                'coupon.updated',
                'coupon.deleted',
                'coupon.toggled',
            ],
        ],
        'members' => [
            'label' => 'اعضا',
            'actions' => [
                'member.added',
                'member.role_changed',
                'member.removed',
                'member.suspended',
                'member.activated',
                'member.password_forced',
            ],
        ],
        'content' => [
            'label' => 'نظرات و پشتیبانی',
            'actions' => ['testimonial.approved', 'testimonial.rejected', 'support.ticket.updated'],
        ],
        'system' => [
            'label' => 'سیستم و مدیران',
            'actions' => [
                'admin.created',
                'admin.two_factor.enabled',
                'admin.two_factor.disabled',
                'admin.updated',
                'admin.password_reset',
                'admin.deleted',
                'admin.profile.updated',
                'user.password.changed',
                'system.cache_cleared',
                'system.backup_run',
            ],
        ],
    ];

    /**
     * Display the audit event report with filters.
     */
    public function index(Request $request): View
    {
        $type = (string) $request->query('type', 'all');

        if ($type !== 'all' && ! array_key_exists($type, self::TYPES)) {
            $type = 'all';
        }

        $search = trim((string) $request->query('q', ''));
        $fromDate = JalaliDate::parse((string) $request->query('from', ''));
        $toDate = JalaliDate::parse((string) $request->query('to', ''));

        if ($fromDate !== null && $toDate !== null && $fromDate->greaterThan($toDate)) {
            [$fromDate, $toDate] = [$toDate, $fromDate];
        }

        $logs = AuditLog::query()
            ->with(['actor', 'store'])
            ->when($type !== 'all', fn ($query) => $query->whereIn('action', self::TYPES[$type]['actions']))
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('action', 'like', '%'.$search.'%')
                    ->orWhereHas('actor', fn ($actorQuery) => $actorQuery
                        ->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%'))
                    ->orWhereHas('store', fn ($storeQuery) => $storeQuery->where('name', 'like', '%'.$search.'%'));
            }))
            ->when($fromDate !== null, fn ($query) => $query->where('created_at', '>=', $fromDate->copy()->startOfDay()))
            ->when($toDate !== null, fn ($query) => $query->where('created_at', '<=', $toDate->copy()->endOfDay()))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.audit-logs.index', [
            'logs' => $logs,
            'type' => $type,
            'search' => $search,
            'from' => $fromDate !== null ? JalaliDate::format($fromDate, '{Y}/{m}/{d}') : '',
            'to' => $toDate !== null ? JalaliDate::format($toDate, '{Y}/{m}/{d}') : '',
            'types' => array_map(fn (array $group): string => $group['label'], self::TYPES),
        ]);
    }
}
