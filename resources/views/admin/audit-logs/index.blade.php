@use('App\Enums\UserRole')

@extends('layouts.admin')

@section('title', 'گزارش رویدادها')
@section('page-heading', 'گزارش رویدادها')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold tracking-tight">گزارش رویدادها</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
            چه کسی و چه زمانی فروشگاه را تعلیق کرد، چه کسی پلن را از رایگان به ویژه تغییر داد و چه تلاش‌های ناموفق ورود یا دسترسی غیرمجاز ثبت شده است.
        </p>
    </div>

    @php
        $tabs = ['all' => 'همه رویدادها'] + $types;
    @endphp

    <div class="mb-4 flex flex-wrap items-center gap-2">
        @foreach ($tabs as $key => $label)
            <a
                href="{{ route('admin.audit-logs.index', $key === 'all' ? [] : ['type' => $key]) }}"
                @class([
                    'rounded-lg border px-3 py-1.5 text-sm transition',
                    'border-slate-900 bg-slate-900 font-medium text-white dark:border-slate-100 dark:bg-slate-100 dark:text-slate-900' => $type === $key,
                    'border-slate-300 text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800' => $type !== $key,
                ])
            >
                {{ $label }}
            </a>
        @endforeach
    </div>

    <section class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        @if ($logs->isEmpty())
            <p class="px-5 py-10 text-center text-sm text-slate-500 dark:text-slate-400">رویدادی ثبت نشده است.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">زمان</th>
                            <th scope="col" class="px-5 py-3 font-medium">انجام‌دهنده</th>
                            <th scope="col" class="px-5 py-3 font-medium">رویداد</th>
                            <th scope="col" class="px-5 py-3 font-medium">فروشگاه</th>
                            <th scope="col" class="px-5 py-3 font-medium">جزئیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($logs as $log)
                            <tr class="align-top">
                                <td class="whitespace-nowrap px-5 py-3">{{ $log->created_at?->format('Y-m-d H:i') ?? '—' }}</td>
                                <td class="px-5 py-3">
                                    @if ($log->actor !== null)
                                        <p class="font-medium">{{ $log->actor->name }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400" dir="ltr">{{ $log->actor->email }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                            {{ match ($log->actor->role) {
                                                UserRole::Admin => 'مدیر پلتفرم',
                                                UserRole::Seller => 'فروشنده',
                                                UserRole::Customer => 'مشتری',
                                            } }}
                                        </p>
                                    @else
                                        <span class="text-slate-500 dark:text-slate-400">سیستم / مهمان</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 font-medium">{{ $log->actionLabel() }}</td>
                                <td class="px-5 py-3">
                                    @if ($log->store !== null)
                                        <a href="{{ route('admin.stores.show', $log->store) }}" class="underline-offset-4 hover:underline">{{ $log->store->name }}</a>
                                    @else
                                        {{ $log->meta['store_name'] ?? '—' }}
                                    @endif
                                </td>
                                <td class="max-w-md px-5 py-3 leading-6">{{ $log->details() !== '' ? $log->details() : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 px-5 py-4 dark:border-slate-800">
                {{ $logs->links() }}
            </div>
        @endif
    </section>
@endsection
