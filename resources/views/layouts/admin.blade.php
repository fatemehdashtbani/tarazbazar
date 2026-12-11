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
    <a
        href="{{ route('admin.dashboard') }}"
        @class([
            'rounded-lg px-4 py-3 text-sm transition',
            'bg-slate-700/70 font-semibold text-white' => request()->routeIs('admin.dashboard'),
            'text-slate-300 hover:bg-white/5 hover:text-white' => ! request()->routeIs('admin.dashboard'),
        ])
        @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
    >
        داشبورد
    </a>

    <a
        href="{{ url('/') }}"
        class="rounded-lg px-4 py-3 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white"
    >
        مشاهده سایت
    </a>
@endsection
