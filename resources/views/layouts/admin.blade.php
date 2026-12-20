@extends('layouts.panel')

@section('panel-label', 'مدیریت پلتفرم')

@section('brand')
    <p class="text-lg font-bold leading-7 text-white">تراز بازار</p>
    <p class="mt-2 text-xs text-slate-400">مدیریت پلتفرم</p>
@endsection

@section('context')
    <p class="truncate font-medium text-slate-200">{{ auth()->user()->name }}</p>
    <p class="mt-1 truncate">مدیر کل</p>
@endsection

@section('navigation')
    @php
        $navItems = [
            ['label' => 'داشبورد', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
            ['label' => 'مشاهده سایت اصلی', 'url' => url('/'), 'active' => false],
            ['label' => 'مدیران و فعالیت‌ها', 'route' => 'admin.admins.index', 'active' => request()->routeIs('admin.admins.*')],
            ['label' => 'نظرات مشتریان', 'route' => 'admin.testimonials.index', 'active' => request()->routeIs('admin.testimonials.*')],
            ['label' => 'تیکت‌های پشتیبانی', 'route' => 'admin.support-tickets.index', 'active' => request()->routeIs('admin.support-tickets.*')],
            ['label' => 'گزارش رویدادها', 'route' => 'admin.audit-logs.index', 'active' => request()->routeIs('admin.audit-logs.*')],
            ['label' => 'مدیریت پلن‌ها', 'route' => 'admin.plans.index', 'active' => request()->routeIs('admin.plans.*')],
            ['label' => 'پروفایل من', 'route' => 'admin.profile.show', 'active' => request()->routeIs('admin.profile.*')],
        ];
    @endphp

    @foreach ($navItems as $item)
        <a
            href="{{ $item['url'] ?? route($item['route']) }}"
            @class([
                'rounded-lg px-4 py-3 text-sm transition',
                'bg-slate-700/70 font-semibold text-white' => $item['active'],
                'text-slate-300 hover:bg-white/5 hover:text-white' => ! $item['active'],
            ])
            @if ($item['active']) aria-current="page" @endif
        >
            {{ $item['label'] }}
        </a>
    @endforeach

    <div class="my-2 border-t border-white/10"></div>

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

    <p class="mt-auto px-4 pt-3 text-xs text-slate-500">نسخه v{{ config('app.version', '2.1.0') }}</p>
@endsection
