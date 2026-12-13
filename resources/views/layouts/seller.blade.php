@extends('layouts.panel')

@section('panel-label', 'حسابداری فروشگاه')

@section('brand')
    <p class="text-lg font-bold leading-7 text-white">حسابداری<br>فروشگاه</p>
    <p class="mt-2 text-xs text-slate-400">مدیریت مالی و موجودی</p>
@endsection

@section('context')
    <p class="truncate font-medium text-slate-200">{{ auth()->user()->store?->name }}</p>
    <p class="mt-1 truncate">{{ auth()->user()->name }}</p>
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
        ];

        $currentStore = auth()->user()->store;
        $navItems = array_values(array_filter($navItems, function (array $item) use ($currentStore): bool {
            if (! str_starts_with($item['route'], 'seller.team.')) {
                return true;
            }

            return $currentStore !== null
                && auth()->user()->canDoInStore($currentStore, \App\Enums\StorePermission::MembersView);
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

    <a
        href="{{ route('shop.show', auth()->user()->store) }}"
        class="rounded-lg px-4 py-3 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white"
    >
        مشاهده فروشگاه
    </a>
@endsection
