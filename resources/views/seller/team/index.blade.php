@extends('layouts.seller')

@section('title', 'اعضا و دسترسی')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">اعضا و دسترسی</h1>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
            نقش اعضای فروشگاه {{ $store->name }} را تعیین کنید. هر عضو فقط مجوزهای نقش خود را دارد.
        </p>
    </div>

    @if ($canManage && $store->plan === \App\Enums\StorePlan::Free)
        <div class="mb-6 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800 ring-1 ring-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:ring-amber-900">
            افزودن اعضا فقط در پلن ویژه (Pro) فعال است. برای افزودن عضو به پلن ویژه ارتقا دهید.
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-200 dark:bg-red-950/40 dark:text-red-300 dark:ring-red-900">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200/70 dark:bg-slate-900 dark:ring-slate-800">
        <div class="border-b border-slate-100 px-6 py-4 dark:border-slate-800">
            <h2 class="text-sm font-semibold text-slate-700 dark:text-slate-200">اعضای فعلی</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-xs text-slate-500 dark:text-slate-400">
                        <th class="px-6 py-4 text-right font-medium">نام</th>
                        <th class="px-6 py-4 text-right font-medium">ایمیل</th>
                        <th class="px-6 py-4 text-right font-medium">نقش</th>
                        @if ($canManage)
                            <th class="px-6 py-4 text-left font-medium">عملیات</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($memberships as $membership)
                        <tr class="border-t border-slate-100 dark:border-slate-800">
                            <td class="px-6 py-4 font-medium text-slate-700 dark:text-slate-200">
                                {{ $membership->user?->name }}
                            </td>
                            <td class="px-6 py-4 text-slate-500 dark:text-slate-400" dir="ltr">
                                {{ $membership->user?->email }}
                            </td>
                            <td class="px-6 py-4">
                                @if ($canManage)
                                    <form method="POST" action="{{ route('seller.team.update', $membership) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role"
                                                class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-800 outline-none transition focus:border-slate-400 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->value }}" @selected($membership->role === $role)>{{ $role->label() }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="text-xs text-slate-600 underline-offset-4 hover:text-slate-900 hover:underline dark:text-slate-300 dark:hover:text-white">
                                            ذخیره
                                        </button>
                                    </form>
                                @else
                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                        {{ $membership->role->label() }}
                                    </span>
                                @endif
                            </td>
                            @if ($canManage)
                                <td class="px-6 py-4 text-left">
                                    <form method="POST" action="{{ route('seller.team.destroy', $membership) }}"
                                          onsubmit="return confirm('این عضو از فروشگاه حذف شود؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-red-600 hover:text-red-700">حذف</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    @if ($canManage)
        <section class="mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200/70 dark:bg-slate-900 dark:ring-slate-800">
            <h2 class="text-sm font-semibold text-slate-700 dark:text-slate-200">افزودن عضو</h2>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                عضو جدید باید از قبل در ترازبازار حساب داشته باشد.
            </p>

            <form method="POST" action="{{ route('seller.team.store') }}" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
                @csrf

                <div class="flex-1">
                    <label for="member-email" class="mb-1 block text-xs text-slate-500 dark:text-slate-400">ایمیل</label>
                    <input id="member-email" name="email" type="email" value="{{ old('email') }}" required
                           class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:border-slate-400 focus:bg-white dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:focus:bg-slate-700">
                </div>

                <div class="sm:w-52">
                    <label for="member-role" class="mb-1 block text-xs text-slate-500 dark:text-slate-400">نقش</label>
                    <select id="member-role" name="role" required
                            class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:border-slate-400 focus:bg-white dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:focus:bg-slate-700">
                        @foreach ($assignableRoles as $role)
                            <option value="{{ $role->value }}" @selected(old('role') === $role->value)>{{ $role->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit"
                        class="rounded-lg bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-900">
                    افزودن
                </button>
            </form>
        </section>
    @endif

    <section class="mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200/70 dark:bg-slate-900 dark:ring-slate-800">
        <h2 class="text-sm font-semibold text-slate-700 dark:text-slate-200">ماتریس دسترسی</h2>
        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">هر نقش در هر فروشگاه جداگانه تعیین می‌شود.</p>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="text-slate-500 dark:text-slate-400">
                        <th class="px-3 py-2 text-right font-medium">مجوز</th>
                        @foreach ($roles as $role)
                            <th class="px-3 py-2 text-center font-medium">{{ $role->label() }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach (\App\Enums\StorePermission::cases() as $permission)
                        <tr class="border-t border-slate-100 dark:border-slate-800">
                            <td class="px-3 py-2 text-slate-600 dark:text-slate-300">{{ $permission->label() }}</td>
                            @foreach ($roles as $role)
                                <td class="px-3 py-2 text-center">
                                    @if ($role->can($permission))
                                        <span class="text-emerald-600 dark:text-emerald-400">✓</span>
                                    @else
                                        <span class="text-slate-300 dark:text-slate-600">—</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
