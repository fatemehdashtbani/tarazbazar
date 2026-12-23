@extends('layouts.home')

@section('title', 'تعرفه‌ها و پلن‌ها')
@section('page-heading', 'تعرفه‌ها و پلن‌ها')
@section('meta_description', 'تعرفه‌های تراز بازار: پلن رایگان با ثبت تا ۵۰ کالا، ۵۰ فاکتور، ۱۰ دسته‌بندی و ۱۰۰ مشتری و پلن ویژه (Pro) بدون محدودیت و با افزودن اعضا. قیمت سالانه و جدول مقایسه کامل پلن‌ها.')

@section('navigation')
    @include('layouts.partials.public-navigation', ['active' => 'plans'])
@endsection

@section('content')
    <div class="flex w-full flex-col gap-10">
        <section class="mx-auto max-w-3xl text-center">
            <h2 class="text-xl font-semibold leading-tight tracking-tight sm:text-3xl">تعرفه‌ها و پلن‌ها</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600 dark:text-slate-300">
                پلن رایگان را بدون هزینه شروع کنید. برای کالا، فاکتور، دسته‌بندی و مشتری نامحدود و افزودن اعضا، پلن ویژه (Pro) را انتخاب کنید.
            </p>
        </section>

        <section class="grid w-full grid-cols-1 gap-6 sm:grid-cols-2">
            <div class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h3 class="text-base font-semibold text-slate-900 dark:text-white">پلن رایگان</h3>
                <p class="mt-2 text-2xl font-extrabold tabular-nums text-slate-900 dark:text-white">
                    ۰
                    <span class="text-sm font-normal text-slate-500 dark:text-slate-400">تومان</span>
                </p>
                <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                    برای شروع فروش و ثبت تا ۵۰ کالا، ۵۰ فاکتور، ۱۰ دسته‌بندی و ۱۰۰ مشتری.
                </p>
                <a href="{{ route('register') }}" class="mt-6 rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-center text-sm font-medium text-slate-800 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                    شروع رایگان
                </a>
            </div>

            <div class="flex flex-col rounded-2xl border border-slate-900 bg-white p-6 shadow-sm dark:border-slate-100 dark:bg-slate-900">
                <h3 class="text-base font-semibold text-slate-900 dark:text-white">پلن ویژه (Pro)</h3>
                <p class="mt-2 text-2xl font-extrabold tabular-nums text-slate-900 dark:text-white">
                    {{ number_format((float) $proAnnualPrice) }}
                    <span class="text-sm font-normal text-slate-500 dark:text-slate-400">تومان / سالانه</span>
                </p>
                <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                    کالا، فاکتور، دسته‌بندی و مشتری نامحدود، با امکان افزودن اعضای فروشگاه.
                </p>
                @php $isSeller = auth()->user()?->role === \App\Enums\UserRole::Seller; @endphp
                <a href="{{ $isSeller ? route('seller.upgrade.index') : route('register') }}" class="mt-6 rounded-lg bg-slate-900 px-5 py-2.5 text-center text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white">
                    {{ $isSeller ? 'پرداخت آنلاین و ارتقا' : 'شروع رایگان' }}
                </a>
            </div>
        </section>

        <section class="w-full rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">مقایسه پلن‌ها</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-right text-sm">
                    <thead class="text-slate-500 dark:text-slate-400">
                        <tr>
                            <th class="px-3 py-2 font-medium">امکانات</th>
                            <th class="px-3 py-2 font-medium">پلن رایگان</th>
                            <th class="px-3 py-2 font-medium">پلن ویژه (Pro)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        <tr class="text-slate-800 dark:text-slate-200">
                            <td class="px-3 py-3">تعداد کالا</td>
                            <td class="px-3 py-3">حداکثر ۵۰ کالا</td>
                            <td class="px-3 py-3">نامحدود</td>
                        </tr>
                        <tr class="text-slate-800 dark:text-slate-200">
                            <td class="px-3 py-3">تعداد فاکتور</td>
                            <td class="px-3 py-3">حداکثر ۵۰ فاکتور</td>
                            <td class="px-3 py-3">نامحدود</td>
                        </tr>
                        <tr class="text-slate-800 dark:text-slate-200">
                            <td class="px-3 py-3">دسته‌بندی</td>
                            <td class="px-3 py-3">حداکثر ۱۰ دسته‌بندی</td>
                            <td class="px-3 py-3">نامحدود</td>
                        </tr>
                        <tr class="text-slate-800 dark:text-slate-200">
                            <td class="px-3 py-3">مشتریان</td>
                            <td class="px-3 py-3">حداکثر ۱۰۰ مشتری</td>
                            <td class="px-3 py-3">نامحدود</td>
                        </tr>
                        <tr class="text-slate-800 dark:text-slate-200">
                            <td class="px-3 py-3">اعضای فروشگاه</td>
                            <td class="px-3 py-3">فقط مالک فروشگاه</td>
                            <td class="px-3 py-3">افزودن عضو نامحدود</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="mt-3 text-xs leading-6 text-slate-500 dark:text-slate-400">
                فروشگاه عمومی و سایر امکانات فروش در هر دو پلن فعال است.
            </p>
        </section>

        <section class="w-full rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">پرسش‌های پرتکرار تعرفه</h2>
            <div class="mt-4 flex flex-col divide-y divide-slate-200 dark:divide-slate-800">
                <details class="group py-3">
                    <summary class="cursor-pointer list-none text-sm font-semibold text-slate-800 dark:text-slate-100">
                        تفاوت پلن رایگان و ویژه چیست؟
                    </summary>
                    <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                        در پلن رایگان تا ۵۰ کالا، ۵۰ فاکتور، ۱۰ دسته‌بندی و ۱۰۰ مشتری ثبت می‌شود و افزودن عضو ممکن نیست. در پلن ویژه همه این موارد نامحدود است و می‌توانید عضو اضافه کنید.
                    </p>
                </details>
                <details class="group py-3">
                    <summary class="cursor-pointer list-none text-sm font-semibold text-slate-800 dark:text-slate-100">
                        هزینه پلن ویژه چقدر است؟
                    </summary>
                    <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                        پلن ویژه سالانه {{ number_format((float) $proAnnualPrice) }} تومان است.
                    </p>
                </details>
                <details class="group py-3">
                    <summary class="cursor-pointer list-none text-sm font-semibold text-slate-800 dark:text-slate-100">
                        چطور پلن را عوض کنم؟
                    </summary>
                    <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                        فروشندگان می‌توانند از بخش «ارتقای اشتراک» در پنل فروشگاه، پلن Pro را به‌صورت آنلاین پرداخت و فعال کنند. برای راهنمایی بیشتر از صفحه
                        <a href="{{ route('support') }}" class="font-medium text-slate-800 underline underline-offset-2 dark:text-slate-200">پشتیبانی</a>
                        پیام دهید.
                    </p>
                </details>
            </div>
        </section>

        <p class="text-center text-xs leading-6 text-slate-500 dark:text-slate-400">
            ارتقای پلن Pro به‌صورت آنلاین از بخش «ارتقای اشتراک» در پنل فروشگاه انجام می‌شود. برای راهنمایی بیشتر با
            <a href="{{ route('support') }}" class="font-medium text-slate-700 underline underline-offset-2 dark:text-slate-200">پشتیبانی</a>
            در تماس باشید.
        </p>

        @include('layouts.partials.footer')
    </div>
@endsection
