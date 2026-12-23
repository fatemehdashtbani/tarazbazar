@extends('layouts.panel')

@section('panel-label', 'حسابداری فروشگاه')

@php
    $impersonatedStore = \App\Support\AdminStoreAccess::activeStore(request());
    $isImpersonating = $impersonatedStore !== null;
    $currentStore = $impersonatedStore ?? auth()->user()->store;
    $hasLockedProData = $currentStore !== null && app(\App\Services\PlanLimitService::class)->hasLockedProData($currentStore);
@endphp

@section('brand')
    <p class="text-lg font-bold leading-7 text-white">حسابداری<br>فروشگاه</p>
    <p class="mt-2 text-xs text-slate-400">مدیریت مالی و موجودی</p>
@endsection

@section('context')
    <p class="truncate font-medium text-slate-200">{{ $currentStore?->name }}</p>
    <p class="mt-1 truncate">{{ auth()->user()->name }}</p>
@endsection

@section('panel-banner')
    @if ($isImpersonating && $currentStore !== null)
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900 dark:border-amber-500/40 dark:bg-amber-500/10 dark:text-amber-200" role="status">
            <p>شما به عنوان مدیر پلتفرم در پنل فروشگاه «{{ $currentStore->name }}» هستید.</p>
            <form method="POST" action="{{ route('admin.stores.leave') }}">
                @csrf
                <button type="submit" class="rounded-md border border-amber-400 px-3 py-1.5 text-xs font-medium transition hover:bg-amber-100 dark:border-amber-500/50 dark:hover:bg-amber-500/10">
                    خروج از پنل فروشگاه
                </button>
            </form>
        </div>
    @endif

    @if ($hasLockedProData && $currentStore !== null)
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900 dark:border-amber-500/40 dark:bg-amber-500/10 dark:text-amber-200" role="status">
            <p class="leading-7">
                پلن فروشگاه رایگان است. همه اطلاعات دوره Pro شما (کالاها، فاکتورها و اعضا) بدون کم شدن حفظ شده است؛ فقط افزودن موارد جدید بیشتر از سقف پلن رایگان قفل است.
            </p>
            <a
                href="{{ route('seller.upgrade.index') }}"
                class="rounded-md border border-amber-400 px-3 py-1.5 text-xs font-medium transition hover:bg-amber-100 dark:border-amber-500/50 dark:hover:bg-amber-500/10"
            >
                ارتقای اشتراک
            </a>
        </div>
    @endif
@endsection

@section('navigation')
    @php
        $navItems = [
            ['label' => 'داشبورد', 'route' => 'seller.dashboard', 'active' => request()->routeIs('seller.dashboard')],
            ['label' => 'کالاها و موجودی', 'route' => 'seller.products.index', 'active' => request()->routeIs('seller.products.*')],
            ['label' => 'افزودن کالا', 'route' => 'seller.products.create', 'active' => request()->routeIs('seller.products.create')],
            ['label' => 'ثبت عملیات انبار', 'route' => 'seller.invoices.create', 'active' => request()->routeIs('seller.invoices.create')],
            ['label' => 'فاکتورهای فروش', 'route' => 'seller.invoices.index', 'active' => request()->routeIs('seller.invoices.*')],
            ['label' => 'اعضا و دسترسی', 'route' => 'seller.team.index', 'active' => request()->routeIs('seller.team.*')],
            ['label' => 'ارتقای اشتراک', 'route' => 'seller.upgrade.index', 'active' => request()->routeIs('seller.upgrade.*')],
        ];

        $navItems = array_values(array_filter($navItems, function (array $item) use ($currentStore, $isImpersonating): bool {
            if (! str_starts_with($item['route'], 'seller.team.')) {
                return true;
            }

            return $currentStore !== null
                && ($isImpersonating || auth()->user()->canDoInStore($currentStore, \App\Enums\StorePermission::MembersView));
        }));
    @endphp

    @foreach ($navItems as $item)
        <a
            href="{{ route($item['route']) }}"
            @class([
                'rounded-lg px-4 py-3 text-sm transition',
                'bg-slate-700/70 font-semibold text-white' => $item['active'],
                'text-slate-300 hover:bg-white/5 hover:text-white' => ! $item['active'],
            ])
        >
            {{ $item['label'] }}
        </a>
    @endforeach

    @if ($currentStore !== null)
        <a
            href="{{ route('shop.show', $currentStore) }}"
            class="rounded-lg px-4 py-3 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white"
        >
            مشاهده فروشگاه
        </a>
    @endif
@endsection
