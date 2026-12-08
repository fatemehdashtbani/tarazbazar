@use('App\Enums\StorePlan')
@use('App\Enums\StoreStatus')

@extends('layouts.admin')

@section('title', 'Admin dashboard')
@section('heading', 'Admin dashboard')

@section('content')
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Platform summary">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total stores</p>
            <p class="mt-2 text-3xl font-semibold">{{ $stats['stores'] }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Active stores</p>
            <p class="mt-2 text-3xl font-semibold">{{ $stats['active'] }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Pro stores</p>
            <p class="mt-2 text-3xl font-semibold">{{ $stats['pro'] }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Sales revenue</p>
            <p class="mt-2 text-3xl font-semibold">{{ number_format($stats['revenue'], 2) }}</p>
        </div>
    </section>

    <section class="mt-8 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <header class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h2 class="text-base font-semibold">Stores</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Suspend a store, change its plan, or remove stores without accounting history.</p>
        </header>

        @if ($stores->isEmpty())
            <p class="px-5 py-10 text-center text-sm text-slate-500 dark:text-slate-400">No stores have registered yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">Store</th>
                            <th scope="col" class="px-5 py-3 font-medium">Plan</th>
                            <th scope="col" class="px-5 py-3 font-medium">Status</th>
                            <th scope="col" class="px-5 py-3 font-medium">Products</th>
                            <th scope="col" class="px-5 py-3 font-medium">Invoices</th>
                            <th scope="col" class="px-5 py-3 text-right font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($stores as $store)
                            <tr class="align-top">
                                <td class="px-5 py-4">
                                    <p class="font-medium">{{ $store->name }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">ID {{ $store->id }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                        'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' => $store->plan === StorePlan::Free,
                                        'bg-indigo-100 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300' => $store->plan === StorePlan::Pro,
                                    ])>{{ $store->plan->value }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                        'bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-300' => $store->status === StoreStatus::Active,
                                        'bg-red-100 text-red-700 dark:bg-red-500/10 dark:text-red-300' => $store->status === StoreStatus::Suspended,
                                    ])>{{ $store->status->value }}</span>
                                </td>
                                <td class="px-5 py-4 tabular-nums">{{ $store->products_count }}</td>
                                <td class="px-5 py-4 tabular-nums">{{ $store->invoices_count }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <form method="POST" action="{{ route('admin.stores.status.update', $store) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input
                                                type="hidden"
                                                name="status"
                                                value="{{ $store->status === StoreStatus::Active ? 'suspended' : 'active' }}"
                                            >
                                            <button
                                                type="submit"
                                                @class([
                                                    'rounded-md border px-3 py-1.5 text-xs font-medium transition',
                                                    'border-red-300 text-red-700 hover:bg-red-50 dark:border-red-500/40 dark:text-red-300 dark:hover:bg-red-500/10' => $store->status === StoreStatus::Active,
                                                    'border-green-300 text-green-700 hover:bg-green-50 dark:border-green-500/40 dark:text-green-300 dark:hover:bg-green-500/10' => $store->status === StoreStatus::Suspended,
                                                ])
                                            >
                                                {{ $store->status === StoreStatus::Active ? 'Suspend' : 'Activate' }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.stores.plan.update', $store) }}" class="flex items-center gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <label for="plan-{{ $store->id }}" class="sr-only">Plan for {{ $store->name }}</label>
                                            <select
                                                id="plan-{{ $store->id }}"
                                                name="plan"
                                                class="rounded-md border border-slate-300 bg-white px-2 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800"
                                            >
                                                @foreach (StorePlan::cases() as $plan)
                                                    <option value="{{ $plan->value }}" @selected($store->plan === $plan)>{{ $plan->value }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
                                                Save
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.stores.destroy', $store) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                @disabled($store->invoices_count > 0)
                                                title="{{ $store->invoices_count > 0 ? 'Stores with invoices cannot be deleted.' : 'Delete store' }}"
                                                class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                                            >
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
