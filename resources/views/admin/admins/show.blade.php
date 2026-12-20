@extends('layouts.admin')

@section('title', 'فعالیت‌های مدیر')
@section('page-heading', 'فعالیت‌های مدیر')

@section('content')
    <div class="mb-6">
        <a
            href="{{ route('admin.admins.index') }}"
            class="text-sm text-slate-500 underline-offset-4 hover:text-slate-900 hover:underline dark:text-slate-400 dark:hover:text-white"
        >
            بازگشت به فهرست مدیران
        </a>
        <h2 class="mt-2 text-2xl font-bold tracking-tight">{{ $admin->name }}</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">اطلاعات حساب و فعالیت‌های این مدیر در پنل مدیریت.</p>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <h3 class="text-base font-semibold">اطلاعات مدیر</h3>
        <dl class="mt-4 grid grid-cols-1 gap-x-6 gap-y-3 text-sm sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <dt class="text-xs text-slate-500 dark:text-slate-400">نام و نام خانوادگی</dt>
                <dd class="mt-0.5 font-medium">{{ $admin->name }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500 dark:text-slate-400">ایمیل</dt>
                <dd class="mt-0.5" dir="ltr">{{ $admin->email }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500 dark:text-slate-400">شماره تماس</dt>
                <dd class="mt-0.5" dir="ltr">{{ $admin->phone ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500 dark:text-slate-400">نقش</dt>
                <dd class="mt-0.5">مدیر کل پلتفرم</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500 dark:text-slate-400">شناسه</dt>
                <dd class="mt-0.5">{{ $admin->id }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500 dark:text-slate-400">تاریخ عضویت</dt>
                <dd class="mt-0.5">{{ $admin->created_at?->format('Y-m-d H:i') ?? '—' }}</dd>
            </div>
        </dl>
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h3 class="text-base font-semibold">فعالیت‌ها</h3>
        </header>
        @include('admin.partials.activity', ['logs' => $logs])
    </section>
@endsection
