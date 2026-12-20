@use('Illuminate\Support\Carbon')

@extends('layouts.admin')

@section('title', 'مدیران و فعالیت‌ها')
@section('page-heading', 'مدیران و فعالیت‌ها')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold tracking-tight">مدیران پلتفرم</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">مدیر جدید را اضافه کنید و فعالیت هر مدیر را ببینید.</p>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h3 class="text-base font-semibold">افزودن مدیر جدید</h3>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">مدیر جدید با نقش مدیر کل به همه بخش‌های پنل مدیریت دسترسی دارد.</p>
        </header>

        <form method="POST" action="{{ route('admin.admins.store') }}" class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2">
            @csrf

            <div>
                <label for="admin-name" class="text-xs text-slate-500 dark:text-slate-400">نام و نام خانوادگی</label>
                <input
                    id="admin-name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                >
            </div>

            <div>
                <label for="admin-phone" class="text-xs text-slate-500 dark:text-slate-400">شماره تماس</label>
                <input
                    id="admin-phone"
                    name="phone"
                    type="tel"
                    dir="ltr"
                    value="{{ old('phone') }}"
                    placeholder="09123456789"
                    required
                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                >
            </div>

            <div>
                <label for="admin-email" class="text-xs text-slate-500 dark:text-slate-400">ایمیل</label>
                <input
                    id="admin-email"
                    name="email"
                    type="email"
                    dir="ltr"
                    value="{{ old('email') }}"
                    required
                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                >
            </div>

            <div>
                <label for="admin-password" class="text-xs text-slate-500 dark:text-slate-400">رمز عبور</label>
                <input
                    id="admin-password"
                    name="password"
                    type="password"
                    required
                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                >
            </div>

            <div>
                <label for="admin-password-confirmation" class="text-xs text-slate-500 dark:text-slate-400">تکرار رمز عبور</label>
                <input
                    id="admin-password-confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                >
            </div>

            <div class="flex items-end sm:col-span-2">
                <button
                    type="submit"
                    class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                >
                    افزودن مدیر
                </button>
            </div>
        </form>
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h3 class="text-base font-semibold">فهرست مدیران</h3>
        </header>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-medium">نام</th>
                        <th scope="col" class="px-5 py-3 font-medium">ایمیل</th>
                        <th scope="col" class="px-5 py-3 font-medium">شماره تماس</th>
                        <th scope="col" class="px-5 py-3 font-medium">تعداد فعالیت</th>
                        <th scope="col" class="px-5 py-3 font-medium">آخرین فعالیت</th>
                        <th scope="col" class="px-5 py-3 text-left font-medium">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @foreach ($admins as $admin)
                        <tr>
                            <td class="px-5 py-3 font-medium">
                                {{ $admin->name }}
                                @if (auth()->id() === $admin->id)
                                    <span class="mr-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300">شما</span>
                                @endif
                            </td>
                            <td class="px-5 py-3" dir="ltr">{{ $admin->email }}</td>
                            <td class="px-5 py-3" dir="ltr">{{ $admin->phone ?? '—' }}</td>
                            <td class="px-5 py-3 tabular-nums">{{ $admin->audit_logs_count }}</td>
                            <td class="px-5 py-3 whitespace-nowrap">{{ $admin->last_activity_at ? Carbon::parse($admin->last_activity_at)->format('Y-m-d H:i') : '—' }}</td>
                            <td class="px-5 py-3 text-left">
                                <a
                                    href="{{ route('admin.admins.show', $admin) }}"
                                    class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                                >
                                    مشاهده فعالیت‌ها
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
