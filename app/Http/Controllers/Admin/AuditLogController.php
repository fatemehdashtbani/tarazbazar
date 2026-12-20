<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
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
                'store.slug.updated',
                'store.deleted',
                'store.entered',
                'store.left',
                'store.trial.activated',
            ],
        ],
        'access' => [
            'label' => 'ورود و دسترسی',
            'actions' => ['auth.login_failed', 'auth.login_blocked', 'access.denied'],
        ],
        'finance' => [
            'label' => 'پلن و پرداخت',
            'actions' => [
                'subscription.payment.recorded',
                'plan.limits.updated',
                'coupon.created',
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

        $logs = AuditLog::query()
            ->with(['actor', 'store'])
            ->when($type !== 'all', fn ($query) => $query->whereIn('action', self::TYPES[$type]['actions']))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.audit-logs.index', [
            'logs' => $logs,
            'type' => $type,
            'types' => array_map(fn (array $group): string => $group['label'], self::TYPES),
        ]);
    }
}
