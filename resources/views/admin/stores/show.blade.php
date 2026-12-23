@use('App\Enums\StorePlan')
@use('App\Enums\StoreStatus')
@use('App\Support\JalaliDate')
@use('App\Support\PersianDigits')

@extends('layouts.admin')

@section('title', 'جزئیات فروشگاه')
@section('page-heading', 'جزئیات فروشگاه')

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <a
                href="{{ route('admin.dashboard') }}"
                class="text-sm text-slate-500 underline-offset-4 hover:text-slate-900 hover:underline dark:text-slate-400 dark:hover:text-white"
            >
                بازگشت به داشبورد
            </a>
            <h2 class="mt-2 text-2xl font-bold tracking-tight">{{ $store->name }}</h2>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                <span @class([
                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                    'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' => $store->plan === StorePlan::Free,
                    'bg-indigo-100 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300' => $store->plan === StorePlan::Pro,
                ])>{{ $store->plan->label() }}</span>
                <span @class([
                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                    'bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-300' => $store->status === StoreStatus::Active,
                    'bg-red-100 text-red-700 dark:bg-red-500/10 dark:text-red-300' => $store->status === StoreStatus::Suspended,
                ])>{{ $store->status->label() }}</span>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($store->status === StoreStatus::Active)
                <form method="POST" action="{{ route('admin.stores.enter', $store) }}">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                    >
                        ورود به پنل این فروشگاه
                    </button>
                </form>

                <a
                    href="{{ route('shop.show', $store) }}"
                    target="_blank"
                    rel="noopener"
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    مشاهده سایت
                </a>
            @else
                <span
                    title="فروشگاه تعلیق‌شده است؛ برای ورود به پنل ابتدا آن را فعال کنید."
                    class="cursor-not-allowed rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-400 opacity-50 dark:border-slate-700 dark:text-slate-500"
                >
                    ورود به پنل این فروشگاه
                </span>
            @endif
        </div>
    </div>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5" aria-label="خلاصه مالی فروشگاه">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">فروش کل</p>
            <p class="mt-2 text-2xl font-semibold tabular-nums">{{ number_format($salesTotal) }}</p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">تومان</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">خرید کل</p>
            <p class="mt-2 text-2xl font-semibold tabular-nums">{{ number_format($purchaseTotal) }}</p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">تومان</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">سود و زیان</p>
            <p @class([
                'mt-2 text-2xl font-semibold tabular-nums',
                'text-green-700 dark:text-green-400' => $profit >= 0,
                'text-red-700 dark:text-red-400' => $profit < 0,
            ])>{{ number_format($profit) }}</p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">تومان</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">محصولات</p>
            <p class="mt-2 text-2xl font-semibold tabular-nums">{{ $store->products_count }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">فاکتورها</p>
            <p class="mt-2 text-2xl font-semibold tabular-nums">{{ $store->invoices_count }}</p>
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h3 class="text-base font-semibold">اطلاعات فروشگاه</h3>
            <dl class="mt-4 grid grid-cols-1 gap-x-6 gap-y-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs text-slate-500 dark:text-slate-400">نام فروشگاه</dt>
                    <dd class="mt-0.5 font-medium">{{ $store->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500 dark:text-slate-400">شناسه</dt>
                    <dd class="mt-0.5">{{ $store->id }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500 dark:text-slate-400">نشانی سایت</dt>
                    <dd class="mt-0.5" dir="ltr">{{ url('/') }}/{{ $store->slug }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500 dark:text-slate-400">پلن</dt>
                    <dd class="mt-0.5">{{ $store->plan->label() }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500 dark:text-slate-400">وضعیت</dt>
                    <dd class="mt-0.5">{{ $store->status->label() }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500 dark:text-slate-400">انقضای اشتراک</dt>
                    <dd class="mt-0.5">{{ $store->pro_expires_at !== null ? JalaliDate::format($store->pro_expires_at, '{Y}/{m}/{d}') : '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500 dark:text-slate-400">تاریخ ثبت فروشگاه</dt>
                    <dd class="mt-0.5">{{ $store->created_at !== null ? JalaliDate::format($store->created_at, '{Y}/{m}/{d} {H}:{i}') : '—' }}</dd>
                </div>
            </dl>

            <form method="POST" action="{{ route('admin.stores.slug.update', $store) }}" class="mt-4 border-t border-slate-200 pt-4 dark:border-slate-800">
                @csrf
                @method('PATCH')
                <label for="store-slug" class="text-xs text-slate-500 dark:text-slate-400">تغییر نشانی سایت</label>
                <div class="mt-1.5 flex flex-col gap-2 sm:flex-row">
                    <input
                        id="store-slug"
                        name="slug"
                        type="text"
                        dir="ltr"
                        value="{{ old('slug', $store->slug) }}"
                        placeholder="my-store"
                        class="w-full flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                    <button
                        type="submit"
                        class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                    >
                        ذخیره نشانی
                    </button>
                </div>
                <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                    فقط حروف انگلیسی کوچک، عدد و خط تیره. نشانی جدید بلافاصله در آدرس سایت اعمال می‌شود.
                </p>
                @error('slug')
                    <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </form>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h3 class="text-base font-semibold">اطلاعات فروشنده</h3>

            @if ($owners->isEmpty())
                <p class="mt-4 text-sm text-slate-500 dark:text-slate-400">مالکی برای این فروشگاه ثبت نشده است.</p>
            @else
                <div class="mt-4 flex flex-col gap-4">
                    @foreach ($owners as $owner)
                        <dl class="grid grid-cols-1 gap-x-6 gap-y-3 text-sm sm:grid-cols-2">
                            <div>
                                <dt class="text-xs text-slate-500 dark:text-slate-400">نام و نام خانوادگی</dt>
                                <dd class="mt-0.5 font-medium">{{ $owner->user?->name ?? '—' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-500 dark:text-slate-400">شماره تماس</dt>
                                <dd class="mt-0.5" dir="ltr">{{ $owner->user?->phone ?? '—' }}</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-xs text-slate-500 dark:text-slate-400">ایمیل</dt>
                                <dd class="mt-0.5" dir="ltr">{{ $owner->user?->email ?? '—' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-500 dark:text-slate-400">آخرین ورود</dt>
                                <dd class="mt-0.5">{{ $owner->user?->last_login_at !== null ? JalaliDate::format($owner->user->last_login_at, '{Y}/{m}/{d} {H}:{i}') : '—' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-500 dark:text-slate-400">تعداد فروشگاه‌های عضو شده</dt>
                                <dd class="mt-0.5">{{ PersianDigits::of($owner->user?->stores_count ?? 0) }}</dd>
                            </div>
                        </dl>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h3 class="text-base font-semibold">اعضای سایت</h3>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">حساب عضو را تعلیق کنید یا او را به تغییر رمز عبور در ورود بعدی مجبور کنید.</p>
        </header>

        @if ($members->isEmpty())
            <p class="px-5 py-8 text-center text-sm text-slate-500 dark:text-slate-400">عضوی برای این فروشگاه ثبت نشده است.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">نام و نام خانوادگی</th>
                            <th scope="col" class="px-5 py-3 font-medium">نقش</th>
                            <th scope="col" class="px-5 py-3 font-medium">شماره تماس</th>
                            <th scope="col" class="px-5 py-3 font-medium">ایمیل</th>
                            <th scope="col" class="px-5 py-3 font-medium">آخرین ورود</th>
                            <th scope="col" class="px-5 py-3 font-medium">تعداد فروشگاه</th>
                            <th scope="col" class="px-5 py-3 font-medium">وضعیت حساب</th>
                            <th scope="col" class="px-5 py-3 font-medium">تاریخ عضویت</th>
                            <th scope="col" class="px-5 py-3 text-left font-medium">عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($members as $member)
                            @php $memberUser = $member->user; @endphp
                            <tr class="align-top">
                                <td class="px-5 py-3 font-medium">{{ $memberUser?->name ?? '—' }}</td>
                                <td class="px-5 py-3">{{ $member->role->label() }}</td>
                                <td class="px-5 py-3" dir="ltr">{{ $memberUser?->phone ?? '—' }}</td>
                                <td class="px-5 py-3" dir="ltr">{{ $memberUser?->email ?? '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-3">{{ $memberUser?->last_login_at !== null ? JalaliDate::format($memberUser->last_login_at, '{Y}/{m}/{d} {H}:{i}') : '—' }}</td>
                                <td class="px-5 py-3 tabular-nums">{{ PersianDigits::of($memberUser?->stores_count ?? 0) }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex flex-wrap gap-1">
                                        @if ($memberUser?->suspended_at !== null)
                                            <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-700 dark:bg-red-500/10 dark:text-red-300">تعلیق‌شده</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-700 dark:bg-green-500/10 dark:text-green-300">فعال</span>
                                        @endif
                                        @if ($memberUser?->must_change_password)
                                            <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">نیازمند تغییر رمز</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3">{{ $member->created_at !== null ? JalaliDate::format($member->created_at, '{Y}/{m}/{d} {H}:{i}') : '—' }}</td>
                                <td class="px-5 py-3">
                                    @if ($memberUser !== null)
                                        <div class="flex flex-wrap items-center justify-end gap-2">
                                            <form method="POST" action="{{ route('admin.stores.members.suspend', [$store, $member]) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    @class([
                                                        'rounded-md border px-3 py-1.5 text-xs font-medium transition',
                                                        'border-green-300 text-green-700 hover:bg-green-50 dark:border-green-500/40 dark:text-green-300 dark:hover:bg-green-500/10' => $memberUser->suspended_at !== null,
                                                        'border-red-300 text-red-700 hover:bg-red-50 dark:border-red-500/40 dark:text-red-300 dark:hover:bg-red-500/10' => $memberUser->suspended_at === null,
                                                    ])
                                                >
                                                    {{ $memberUser->suspended_at !== null ? 'رفع تعلیق' : 'تعلیق حساب' }}
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.stores.members.force-password', [$store, $member]) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    @disabled($memberUser->must_change_password)
                                                    class="rounded-md border border-amber-300 px-3 py-1.5 text-xs font-medium text-amber-800 transition hover:bg-amber-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-amber-500/40 dark:text-amber-300 dark:hover:bg-amber-500/10"
                                                >
                                                    اجبار به تغییر رمز عبور
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h3 class="text-base font-semibold">تغییرات فروشنده</h3>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">آخرین تغییراتی که فروشنده در این فروشگاه ثبت کرده است.</p>
        </header>

        @if ($sellerChanges->isEmpty())
            <p class="px-5 py-8 text-center text-sm text-slate-500 dark:text-slate-400">تغییری توسط فروشنده ثبت نشده است.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">زمان</th>
                            <th scope="col" class="px-5 py-3 font-medium">فروشنده</th>
                            <th scope="col" class="px-5 py-3 font-medium">رویداد</th>
                            <th scope="col" class="px-5 py-3 font-medium">جزئیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($sellerChanges as $log)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-3">{{ $log->created_at !== null ? JalaliDate::format($log->created_at, '{Y}/{m}/{d} {H}:{i}') : '—' }}</td>
                                <td class="px-5 py-3">{{ $log->actor?->name ?? '—' }}</td>
                                <td class="px-5 py-3 font-medium">{{ $log->actionLabel() }}</td>
                                <td class="px-5 py-3">{{ $log->details() !== '' ? $log->details() : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h3 class="text-base font-semibold">محصولات فروشگاه</h3>
            </header>

            @if ($products->isEmpty())
                <p class="px-5 py-8 text-center text-sm text-slate-500 dark:text-slate-400">محصولی ثبت نشده است.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                        <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-medium">عنوان</th>
                                <th scope="col" class="px-5 py-3 font-medium">قیمت (تومان)</th>
                                <th scope="col" class="px-5 py-3 font-medium">موجودی</th>
                                <th scope="col" class="px-5 py-3 font-medium">وضعیت</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            @foreach ($products as $product)
                                <tr>
                                    <td class="px-5 py-3 font-medium">{{ $product->title }}</td>
                                    <td class="px-5 py-3 tabular-nums">{{ number_format((float) $product->price) }}</td>
                                    <td class="px-5 py-3 tabular-nums">{{ $product->stock }}</td>
                                    <td class="px-5 py-3">{{ $product->is_published ? 'منتشر شده' : 'پیش‌نویس' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h3 class="text-base font-semibold">فاکتورهای فروشگاه</h3>
            </header>

            @if ($invoices->isEmpty())
                <p class="px-5 py-8 text-center text-sm text-slate-500 dark:text-slate-400">فاکتوری ثبت نشده است.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                        <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-medium">شماره</th>
                                <th scope="col" class="px-5 py-3 font-medium">نوع</th>
                                <th scope="col" class="px-5 py-3 font-medium">مشتری</th>
                                <th scope="col" class="px-5 py-3 font-medium">مبلغ (تومان)</th>
                                <th scope="col" class="px-5 py-3 font-medium">تاریخ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            @foreach ($invoices as $invoice)
                                <tr>
                                    <td class="px-5 py-3">#{{ $invoice->id }}</td>
                                    <td class="px-5 py-3">{{ $invoice->type->label() }}</td>
                                    <td class="px-5 py-3">{{ $invoice->customer_name ?? '—' }}</td>
                                    <td class="px-5 py-3 tabular-nums">{{ number_format((float) $invoice->total_amount) }}</td>
                                    <td class="px-5 py-3">{{ $invoice->created_at !== null ? JalaliDate::format($invoice->created_at, '{Y}/{m}/{d} {H}:{i}') : '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection
