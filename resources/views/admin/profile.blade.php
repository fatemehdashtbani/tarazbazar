@use('App\Support\JalaliDate')

@extends('layouts.admin')

@section('title', 'پروفایل من')
@section('page-heading', 'پروفایل من')

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold tracking-tight">اطلاعات مدیر</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">اطلاعات حساب و فعالیت‌های اخیر شما در پنل مدیریت.</p>
        </div>
        <a
            href="{{ route('admin.admins.index') }}"
            class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
        >
            مدیران و فعالیت‌ها
        </a>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <h3 class="text-base font-semibold">اطلاعات حساب</h3>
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
                <dt class="text-xs text-slate-500 dark:text-slate-400">آخرین ورود</dt>
                <dd class="mt-0.5">{{ $admin->last_login_at !== null ? JalaliDate::format($admin->last_login_at, '{Y}/{m}/{d} {H}:{i}') : '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500 dark:text-slate-400">تاریخ عضویت</dt>
                <dd class="mt-0.5">{{ $admin->created_at !== null ? JalaliDate::format($admin->created_at, '{Y}/{m}/{d} {H}:{i}') : '—' }}</dd>
            </div>
        </dl>
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h3 class="text-base font-semibold">ویرایش پروفایل</h3>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">نام، ایمیل و شماره تماس خود را ویرایش کنید. برای تغییر رمز، رمز فعلی را وارد کنید.</p>
        </header>

        <form method="POST" action="{{ route('admin.profile.update') }}" class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2">
            @csrf
            @method('PUT')

            <div>
                <label for="profile-name" class="text-xs text-slate-500 dark:text-slate-400">نام و نام خانوادگی</label>
                <input
                    id="profile-name"
                    name="name"
                    type="text"
                    value="{{ old('name', $admin->name) }}"
                    required
                    maxlength="255"
                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                >
                @error('name')
                    <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="profile-phone" class="text-xs text-slate-500 dark:text-slate-400">شماره تماس</label>
                <input
                    id="profile-phone"
                    name="phone"
                    type="tel"
                    dir="ltr"
                    value="{{ old('phone', $admin->phone) }}"
                    placeholder="09123456789"
                    required
                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                >
                @error('phone')
                    <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="profile-email" class="text-xs text-slate-500 dark:text-slate-400">ایمیل</label>
                <input
                    id="profile-email"
                    name="email"
                    type="email"
                    dir="ltr"
                    value="{{ old('email', $admin->email) }}"
                    required
                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                >
                @error('email')
                    <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2 mt-2 border-t border-slate-200 pt-4 dark:border-slate-800">
                <p class="text-sm font-medium">تغییر رمز عبور <span class="text-xs font-normal text-slate-500 dark:text-slate-400">(اختیاری)</span></p>
            </div>

            <div>
                <label for="profile-current-password" class="text-xs text-slate-500 dark:text-slate-400">رمز عبور فعلی</label>
                <input
                    id="profile-current-password"
                    name="current_password"
                    type="password"
                    autocomplete="current-password"
                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                >
                @error('current_password')
                    <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="profile-password" class="text-xs text-slate-500 dark:text-slate-400">رمز عبور جدید</label>
                <input
                    id="profile-password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                >
                @error('password')
                    <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="profile-password-confirmation" class="text-xs text-slate-500 dark:text-slate-400">تکرار رمز عبور جدید</label>
                <input
                    id="profile-password-confirmation"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                >
            </div>

            <div class="sm:col-span-2">
                <button
                    type="submit"
                    class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                >
                    ذخیره تغییرات
                </button>
            </div>
        </form>
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-semibold">ورود دومرحله‌ای (2FA)</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    وضعیت:
                    @if ($admin->hasTwoFactorEnabled())
                        <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-700 dark:bg-green-500/10 dark:text-green-300">فعال</span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300">غیرفعال</span>
                    @endif
                </p>
            </div>
            <a
                href="{{ route('admin.two-factor.show') }}"
                class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
            >
                {{ $admin->hasTwoFactorEnabled() ? 'مدیریت ورود دومرحله‌ای' : 'فعال‌سازی ورود دومرحله‌ای' }}
            </a>
        </div>
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h3 class="text-base font-semibold">فعالیت‌های اخیر من</h3>
        </header>
        @include('admin.partials.activity', ['logs' => $logs])
    </section>
@endsection
