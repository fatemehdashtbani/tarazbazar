@use('App\Enums\AdminPermission')
@use('App\Support\PersianDigits')

@extends('layouts.panel')

@section('panel-label', 'مدیریت پلتفرم')

@section('brand')
    <p class="text-lg font-bold leading-7 text-white">تراز بازار</p>
    <p class="mt-2 text-xs text-slate-400">مدیریت پلتفرم</p>
@endsection

@section('context')
    <p class="truncate font-medium text-slate-200">{{ auth()->user()->name }}</p>
    <p class="mt-1 truncate">{{ auth()->user()->isSuperAdmin() ? 'مدیر کل' : 'مدیر با دسترسی محدود' }}</p>
@endsection

@section('navigation')
    @php
        $adminUser = auth()->user();
        $alertSummary = app(\App\Support\AdminAlerts::class)->summary();
        $navItems = [
            ['label' => 'داشبورد', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
            ['label' => 'مشاهده سایت اصلی', 'url' => url('/'), 'active' => false],
            [
                'label' => 'اعلان‌ها',
                'route' => 'admin.notifications.index',
                'active' => request()->routeIs('admin.notifications.*'),
                'permission' => AdminPermission::Notifications,
                'badge' => $alertSummary['total'],
                'badge_title' => 'تیکت‌های طولانی‌شده: '.$alertSummary['stale_tickets'].' — فروشگاه‌های نزدیک انقضا: '.$alertSummary['expiring_stores'].' — نظرات در انتظار بررسی: '.$alertSummary['pending_testimonials'],
            ],
            ['label' => 'گزارش مالی', 'route' => 'admin.reports.index', 'active' => request()->routeIs('admin.reports.*'), 'permission' => AdminPermission::Reports],
            ['label' => 'مدیران و فعالیت‌ها', 'route' => 'admin.admins.index', 'active' => request()->routeIs('admin.admins.*'), 'super' => true],
            [
                'label' => 'نظرات مشتریان',
                'route' => 'admin.testimonials.index',
                'active' => request()->routeIs('admin.testimonials.*'),
                'permission' => AdminPermission::Testimonials,
                'badge' => $alertSummary['pending_testimonials'],
                'badge_title' => 'نظرات در انتظار بررسی: '.$alertSummary['pending_testimonials'],
            ],
            [
                'label' => 'تیکت‌های پشتیبانی',
                'route' => 'admin.support-tickets.index',
                'active' => request()->routeIs('admin.support-tickets.*'),
                'permission' => AdminPermission::Support,
                'badge' => $alertSummary['open_tickets'],
                'badge_title' => 'تیکت‌های باز بدون پاسخ: '.$alertSummary['open_tickets'],
            ],
            ['label' => 'گزارش رویدادها', 'route' => 'admin.audit-logs.index', 'active' => request()->routeIs('admin.audit-logs.*'), 'permission' => AdminPermission::AuditLogs],
            ['label' => 'مدیریت پلن‌ها', 'route' => 'admin.plans.index', 'active' => request()->routeIs('admin.plans.*'), 'permission' => AdminPermission::Plans],
            ['label' => 'پروفایل من', 'route' => 'admin.profile.show', 'active' => request()->routeIs('admin.profile.*')],
        ];

        $navItems = array_values(array_filter($navItems, fn (array $item): bool => (! isset($item['permission']) || $adminUser->hasAdminPermission($item['permission']))
            && (! isset($item['super']) || $adminUser->isSuperAdmin())));
    @endphp

    @foreach ($navItems as $item)
        <a
            href="{{ $item['url'] ?? route($item['route']) }}"
            @class([
                'flex items-center justify-between gap-2 rounded-lg px-4 py-3 text-sm transition',
                'bg-slate-700/70 font-semibold text-white' => $item['active'],
                'text-slate-300 hover:bg-white/5 hover:text-white' => ! $item['active'],
            ])
            @if ($item['active']) aria-current="page" @endif
        >
            <span>{{ $item['label'] }}</span>
            @if (($item['badge'] ?? 0) > 0)
                <span
                    class="inline-flex min-w-6 items-center justify-center rounded-full bg-red-500 px-2 py-0.5 text-xs font-semibold tabular-nums text-white"
                    title="{{ $item['badge_title'] ?? '' }}"
                >{{ PersianDigits::of($item['badge']) }}</span>
            @endif
        </a>
    @endforeach

    <div class="my-2 border-t border-white/10"></div>

    @if ($adminUser->hasAdminPermission(AdminPermission::System))
        <a
            href="{{ route('admin.system.index') }}"
            @class([
                'rounded-lg px-4 py-3 text-sm transition',
                'bg-slate-700/70 font-semibold text-white' => request()->routeIs('admin.system.*'),
                'text-slate-300 hover:bg-white/5 hover:text-white' => ! request()->routeIs('admin.system.*'),
            ])
            @if (request()->routeIs('admin.system.*')) aria-current="page" @endif
        >
            سلامت سیستم
        </a>
    @endif

    <p class="mt-auto px-4 pt-3 text-xs text-slate-500">نسخه v{{ config('app.version', '2.1.0') }}</p>
@endsection
