@extends('layouts.shop')

@section('title', 'سفارش‌های من — '.$store->name)

@section('content')
    <h1 class="text-3xl font-semibold tracking-tight">سفارش‌های من</h1>
    <p class="mt-2 text-stone-500">سفارش‌هایی که در این نشست ثبت کرده‌اید.</p>

    @if ($invoices->isEmpty())
        <div class="mt-6 rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
            <p class="text-lg font-medium">هنوز سفارشی ثبت نکرده‌اید.</p>
            <p class="mt-1 text-sm text-stone-500">پس از تسویه حساب، سفارش‌های شما اینجا نمایش داده می‌شوند.</p>
            <a
                href="{{ route('shop.show', $store) }}"
                class="mt-6 inline-flex rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800"
            >
                رفتن به فروشگاه
            </a>
        </div>
    @else
        <div class="mt-6 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-50 text-right text-xs uppercase tracking-wider text-stone-500">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-medium">شماره سفارش</th>
                        <th scope="col" class="px-5 py-3 font-medium">تاریخ</th>
                        <th scope="col" class="px-5 py-3 font-medium">مبلغ کل</th>
                        <th scope="col" class="px-5 py-3 font-medium">وضعیت</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @foreach ($invoices as $invoice)
                        <tr>
                            <td class="px-5 py-4 font-medium tabular-nums">#{{ $invoice->id }}</td>
                            <td class="px-5 py-4 text-stone-500">{{ $invoice->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-5 py-4 tabular-nums">{{ number_format((float) $invoice->total_amount, 2) }} تومان</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                                    تکمیل شده
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
