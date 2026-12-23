@use('App\Enums\SupportTicketStatus')
@use('App\Support\JalaliDate')
@extends('layouts.home')

@section('title', 'پیگیری تیکت پشتیبانی')
@section('page-heading', 'پیگیری تیکت پشتیبانی')
@section('meta_description', 'وضعیت تیکت پشتیبانی و پاسخ تیم تراز بازار را با کد رهگیری پیگیری کنید.')

@section('navigation')
    @include('layouts.partials.public-navigation', ['active' => 'support'])
@endsection

@section('content')
    <div class="flex w-full flex-col gap-8">
        <section class="mx-auto w-full max-w-2xl">
            <a
                href="{{ route('support') }}"
                class="text-sm text-slate-500 underline-offset-4 hover:text-slate-900 hover:underline dark:text-slate-400 dark:hover:text-white"
            >
                بازگشت به صفحه پشتیبانی
            </a>
            <h2 class="mt-2 text-xl font-semibold leading-tight tracking-tight sm:text-3xl">پیگیری تیکت پشتیبانی</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600 dark:text-slate-300">
                کد رهگیری پیام خود را وارد کنید تا وضعیت تیکت و پاسخ تیم پشتیبانی را ببینید.
            </p>
        </section>

        <section class="mx-auto w-full max-w-2xl rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <form method="GET" action="{{ route('support.track') }}" class="flex flex-col gap-2 sm:flex-row">
                <div class="flex-1">
                    <label for="track-code" class="sr-only">کد رهگیری</label>
                    <input
                        id="track-code"
                        name="code"
                        type="text"
                        dir="ltr"
                        required
                        maxlength="20"
                        value="{{ $code }}"
                        placeholder="کد رهگیری"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm uppercase text-slate-800 focus:border-slate-500 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
                    >
                </div>
                <button
                    type="submit"
                    class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                >
                    پیگیری تیکت
                </button>
            </form>

            @if ($code !== '' && $ticket === null)
                <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300" role="alert">
                    تیکتی با این کد رهگیری پیدا نشد. کد را بررسی کنید و دوباره تلاش کنید.
                </div>
            @endif

            @if ($ticket !== null)
                <div class="mt-6 border-t border-slate-200 pt-5 dark:border-slate-800">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-base font-semibold text-slate-900 dark:text-white">{{ $ticket->subject }}</h3>
                        <span @class([
                            'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                            'bg-blue-100 text-blue-700 dark:bg-blue-500/10 dark:text-blue-300' => $ticket->status === SupportTicketStatus::Open,
                            'bg-amber-100 text-amber-800 dark:bg-amber-500/10 dark:text-amber-300' => $ticket->status === SupportTicketStatus::InReview,
                            'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' => $ticket->status === SupportTicketStatus::Closed,
                        ])>{{ $ticket->status->label() }}</span>
                    </div>

                    <dl class="mt-4 grid grid-cols-1 gap-2 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-xs text-slate-500 dark:text-slate-400">کد رهگیری</dt>
                            <dd class="mt-0.5 font-medium" dir="ltr">{{ $ticket->tracking_code }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500 dark:text-slate-400">تاریخ ارسال</dt>
                            <dd class="mt-0.5">{{ $ticket->created_at !== null ? JalaliDate::format($ticket->created_at, '{Y}/{m}/{d} {H}:{i}') : '—' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5">
                        <h4 class="text-xs text-slate-500 dark:text-slate-400">متن پیام شما</h4>
                        <p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-700 dark:text-slate-200">{{ $ticket->message }}</p>
                    </div>

                    <div class="mt-5 border-t border-slate-200 pt-4 dark:border-slate-800">
                        <h4 class="text-xs text-slate-500 dark:text-slate-400">پاسخ تیم پشتیبانی</h4>
                        @if (filled($ticket->reply))
                            <div class="mt-2 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm dark:border-emerald-500/30 dark:bg-emerald-500/10">
                                <p class="text-xs text-emerald-700 dark:text-emerald-300">
                                    @if ($ticket->replied_at !== null)
                                        {{ JalaliDate::format($ticket->replied_at, '{Y}/{m}/{d} {H}:{i}') }}
                                    @endif
                                </p>
                                <p class="mt-2 whitespace-pre-line leading-7 text-emerald-900 dark:text-emerald-100">{{ $ticket->reply }}</p>
                            </div>
                            @if ($ticket->attachments->isNotEmpty())
                                <div class="mt-3">
                                    <h4 class="text-xs text-slate-500 dark:text-slate-400">فایل‌های پیوست پاسخ</h4>
                                    <ul class="mt-2 flex flex-col gap-2 text-sm">
                                        @foreach ($ticket->attachments as $attachment)
                                            <li>
                                                <a
                                                    href="{{ route('support.track.attachment', ['attachment' => $attachment, 'code' => $ticket->tracking_code]) }}"
                                                    class="font-medium text-slate-700 underline underline-offset-4 dark:text-slate-200"
                                                >
                                                    {{ $attachment->original_name }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        @else
                            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                                هنوز پاسخی ثبت نشده است. وضعیت تیکت را در این صفحه پیگیری کنید.
                            </p>
                        @endif
                    </div>
                </div>
            @endif
        </section>

        @include('layouts.partials.footer')
    </div>
@endsection
