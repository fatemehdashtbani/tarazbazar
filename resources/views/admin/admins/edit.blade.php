@extends('layouts.admin')

@section('title', 'ویرایش مدیر')
@section('page-heading', 'ویرایش مدیر')

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <a
                href="{{ route('admin.admins.index') }}"
                class="text-sm text-slate-500 underline-offset-4 hover:text-slate-900 hover:underline dark:text-slate-400 dark:hover:text-white"
            >
                بازگشت به فهرست مدیران
            </a>
            <h2 class="mt-2 text-2xl font-bold tracking-tight">ویرایش {{ $admin->name }}</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">اطلاعات حساب مدیر را ویرایش کنید، رمز عبور او را بازنشانی کنید یا حساب را حذف کنید.</p>
        </div>
        <a
            href="{{ route('admin.admins.show', $admin) }}"
            class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
        >
            مشاهده فعالیت‌ها
        </a>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h3 class="text-base font-semibold">اطلاعات مدیر</h3>
        </header>

        <form method="POST" action="{{ route('admin.admins.update', $admin) }}" class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2">
            @csrf
            @method('PUT')

            <div>
                <label for="admin-name" class="text-xs text-slate-500 dark:text-slate-400">نام و نام خانوادگی</label>
                <input
                    id="admin-name"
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
                <label for="admin-phone" class="text-xs text-slate-500 dark:text-slate-400">شماره تماس</label>
                <input
                    id="admin-phone"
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
                <label for="admin-email" class="text-xs text-slate-500 dark:text-slate-400">ایمیل</label>
                <input
                    id="admin-email"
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

            @php
                $selectedPermissions = (array) old('permissions', $admin->admin_permissions ?? []);
                $accessLevel = old('access_level', $admin->isSuperAdmin() ? 'full' : 'limited');
            @endphp
            <div class="rounded-lg border border-slate-200 p-4 sm:col-span-2 dark:border-slate-800">
                <p class="text-sm font-medium">سطح دسترسی</p>
                <div class="mt-2 flex flex-wrap gap-4 text-sm">
                    <label class="flex items-center gap-2">
                        <input type="radio" name="access_level" value="full" @checked($accessLevel === 'full')>
                        مدیر کل — دسترسی کامل
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="access_level" value="limited" @checked($accessLevel === 'limited')>
                        دسترسی محدود
                    </label>
                </div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">اگر «دسترسی محدود» را انتخاب کنید، فقط بخش‌های تیک‌خورده در دسترس این مدیر خواهد بود. سطح دسترسی حساب خودتان را نمی‌توانید محدود کنید.</p>
                <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                    @foreach (\App\Enums\AdminPermission::cases() as $permission)
                        <label class="flex items-start gap-2 text-sm">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->value }}" @checked(in_array($permission->value, $selectedPermissions, true))>
                            <span>
                                <span class="font-medium">{{ $permission->label() }}</span>
                                <span class="block text-xs text-slate-500 dark:text-slate-400">{{ $permission->description() }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('access_level')
                    <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                @error('permissions')
                    <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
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

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h3 class="text-base font-semibold">بازنشانی رمز عبور</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">رمز عبور جدید را برای این مدیر تعیین کنید. رمز فعلی نمایش داده نمی‌شود.</p>
            </header>

            <form method="POST" action="{{ route('admin.admins.password.update', $admin) }}" class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2">
                @csrf
                @method('PUT')

                <div>
                    <label for="reset-password" class="text-xs text-slate-500 dark:text-slate-400">رمز عبور جدید</label>
                    <input
                        id="reset-password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        required
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="reset-password-confirmation" class="text-xs text-slate-500 dark:text-slate-400">تکرار رمز عبور جدید</label>
                    <input
                        id="reset-password-confirmation"
                        name="password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        required
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                </div>

                <div class="sm:col-span-2">
                    <button
                        type="submit"
                        class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                    >
                        بازنشانی رمز عبور
                    </button>
                </div>
            </form>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h3 class="text-base font-semibold">حذف مدیر</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">با حذف حساب، این مدیر دیگر به پنل مدیریت دسترسی ندارد. فعالیت‌های ثبت‌شده او باقی می‌مانند.</p>
            </header>

            <div class="p-5">
                @if (auth()->id() === $admin->id)
                    <p class="text-sm text-slate-500 dark:text-slate-400">نمی‌توانید حساب مدیر خودتان را حذف کنید.</p>
                @else
                    <form
                        method="POST"
                        action="{{ route('admin.admins.destroy', $admin) }}"
                        onsubmit="return confirm('حساب مدیر «{{ $admin->name }}» حذف شود؟')"
                    >
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-700 transition hover:bg-red-50 dark:border-red-500/40 dark:text-red-300 dark:hover:bg-red-500/10"
                        >
                            حذف حساب مدیر
                        </button>
                    </form>
                @endif
            </div>
        </section>
    </div>
@endsection
